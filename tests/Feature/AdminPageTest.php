<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPageTest extends TestCase
{
    public function test_admin_login_page_renders_the_login_form(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('id="admin-login-form"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_admin_dashboard_renders_project_and_skill_crud_forms(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertSee('id="project-form"', false)
            ->assertSee('id="projects-list"', false)
            ->assertSee('id="skill-form"', false)
            ->assertSee('id="skills-list"', false)
            ->assertSee('id="delete-confirm-dialog"', false);
    }
}
