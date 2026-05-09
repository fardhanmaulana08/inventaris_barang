<?php
// ============================================================
// FILE: app/Controllers/ErrorController.php
// ============================================================
namespace Controllers;
use Core\Controller;

class ErrorController extends Controller
{
    public function index(): void   { $this->view('errors.404', ['title' => '404 — Halaman Tidak Ditemukan', 'currentUser' => $this->getCurrentUser(), 'isAdmin' => $this->isAdmin()]); }
    public function notFound(): void { $this->index(); }
}
