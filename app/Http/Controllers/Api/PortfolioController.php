<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

/**
 * PortfolioController
 *
 * Menyajikan data portofolio publik (GET) dan menerima pesan kontak (POST)
 * melalui endpoint RESTful.
 * Semua method mengembalikan JsonResponse dengan format amplop yang konsisten:
 * { "status": ..., "message": ..., "data": ... }
 */
class PortfolioController extends Controller
{
    /**
     * GET /api/portfolio/profile
     * Mengembalikan data profil utama pemilik portofolio.
     */
    public function profile(): JsonResponse
    {
        $profile = Profile::first();

        if (! $profile) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data profil belum dikonfigurasi.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data profil berhasil diambil.',
            'data'    => [
                'id'            => $profile->id,
                'name'          => $profile->full_name,
                'title'         => $profile->headline,
                'bio'           => $profile->bio,
                'email'         => $profile->email,
                'phone'         => $profile->phone,
                'location'      => $profile->location,
                'avatar_url'    => $profile->photo_url,
                'cv_url'        => $profile->cv_url,
                'github_url'    => $profile->github_url,
                'linkedin_url'  => $profile->linkedin_url,
                'instagram_url' => $profile->instagram_url,
            ],
        ]);
    }

    /**
     * GET /api/portfolio/skills
     * Mengembalikan semua skill, diurutkan per kategori lalu nama.
     */
    public function skills(): JsonResponse
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data skill berhasil diambil.',
            'total'   => $skills->count(),
            'data'    => $skills->map(fn ($skill) => [
                'id'       => $skill->id,
                'name'     => $skill->name,
                'category' => $skill->category,
                'level'    => $skill->level,
                'icon'     => $skill->icon,
            ]),
        ]);
    }

    /**
     * GET /api/portfolio/projects
     * Mengembalikan semua proyek beserta skill yang dipakai.
     *
     * Memakai Eager Loading with('skills') agar hanya ada 2 query SQL,
     * berapa pun jumlah proyeknya (mencegah N+1 Query Problem).
     */
    public function projects(): JsonResponse
    {
        $projects = Project::with('skills')
            ->orderBy('created_at', 'desc')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data proyek berhasil diambil.',
            'total'   => $projects->count(),
            'data'    => $projects->map(fn ($project) => $this->formatProject($project)),
        ]);
    }

    /**
     * GET /api/portfolio/projects/{slug}
     * Mengembalikan detail satu proyek berdasarkan slug uniknya.
     * Mengembalikan HTTP 404 (bukan 500) jika slug tidak ditemukan.
     */
    public function projectDetail(string $slug): JsonResponse
    {
        try {
            $project = Project::with('skills')->where('slug', $slug)->firstOrFail();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Proyek dengan slug tersebut tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail proyek berhasil diambil.',
            'data'    => $this->formatProject($project),
        ]);
    }

    /**
     * GET /api/portfolio/experiences
     * Mengembalikan riwayat pendidikan dan pengalaman (yang masih berjalan lebih dulu).
     */
    public function experiences(): JsonResponse
    {
        $experiences = Experience::orderByRaw('is_current DESC, start_date DESC')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pengalaman berhasil diambil.',
            'total'   => $experiences->count(),
            'data'    => $experiences->map(fn ($exp) => [
                'id'           => $exp->id,
                'title'        => $exp->title,
                'organization' => $exp->organization,
                'type'         => $exp->type,
                'start_date'   => $exp->start_date?->format('Y-m-d'),
                'end_date'     => $exp->end_date?->format('Y-m-d'),
                'is_current'   => $exp->is_current,
                'description'  => $exp->description,
            ]),
        ]);
    }

    /**
     * GET /api/portfolio/certificates
     * Mengembalikan semua sertifikat, yang terbaru lebih dulu.
     */
    public function certificates(): JsonResponse
    {
        $certificates = Certificate::orderBy('issued_date', 'desc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data sertifikat berhasil diambil.',
            'total'   => $certificates->count(),
            'data'    => $certificates->map(fn ($cert) => [
                'id'                   => $cert->id,
                'title'                => $cert->title,
                'issuer'               => $cert->issuer,
                'issued_date'          => $cert->issued_date?->format('Y-m-d'),
                'issued_date_readable' => $cert->issued_date?->locale('id')->translatedFormat('d F Y'),
                'credential_url'       => $cert->credential_url,
                'description'          => $cert->description,
            ]),
        ]);
    }

    /**
     * POST /api/portfolio/messages
     * Menerima dan menyimpan pesan dari formulir kontak.
     *
     * Validasi dijalankan lebih dulu oleh StoreMessageRequest (Method Injection).
     * Jika gagal, Laravel langsung membalas HTTP 422 dan kode di bawah tidak dijalankan.
     *
     * @param  StoreMessageRequest  $request  Request yang sudah divalidasi
     */
    public function storeMessage(StoreMessageRequest $request): JsonResponse
    {
        // 1. Hanya data dari field yang terdaftar di rules() (field lain dibuang otomatis).
        $validatedData = $request->validated();

        // 2. Sanitasi tambahan: buang tag HTML untuk mencegah Stored XSS.
        $cleanData = [
            'sender_name'  => strip_tags($validatedData['sender_name']),
            'sender_email' => filter_var($validatedData['sender_email'], FILTER_SANITIZE_EMAIL),
            'subject'      => strip_tags($validatedData['subject']),
            'body'         => strip_tags($validatedData['body']),
        ];

        // 3. Simpan ke tabel messages. Kolom is_read otomatis false (default migrasi).
        $message = Message::create($cleanData);

        // 4. Balas dengan HTTP 201 Created karena ada resource baru yang dibuat.
        return response()->json([
            'status'  => 'success',
            'message' => 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.',
            'data'    => [
                'id'           => $message->id,
                'sender_name'  => $message->sender_name,
                'sender_email' => $message->sender_email,
                'subject'      => $message->subject,
                'body'         => $message->body,
                'created_at'   => $message->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm'),
            ],
        ], 201);
    }

    /**
     * Mengubah model Project menjadi array JSON. Dipakai bersama oleh
     * projects() dan projectDetail() agar bentuknya selalu sama (prinsip DRY).
     * Field created_at / updated_at sengaja tidak ditampilkan.
     */
    private function formatProject(Project $project): array
    {
        return [
            'id'            => $project->id,
            'title'         => $project->title,
            'slug'          => $project->slug,
            'summary'       => $project->summary,
            'description'   => $project->description,
            'thumbnail_url' => $project->thumbnail_url,
            'demo_url'      => $project->demo_url,
            'repo_url'      => $project->github_url,
            'is_featured'   => $project->is_featured,
            'skills'        => $project->skills->map(fn ($skill) => [
                'id'       => $skill->id,
                'name'     => $skill->name,
                'category' => $skill->category,
            ]),
        ];
    }
}
