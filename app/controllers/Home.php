<?php
class Home extends Controller
{
    public function index()
    {
        // If already logged in, go straight to dashboard
        if (isLoggedIn()) {
            redirect('dashboard');
        }
        $this->view('home/index', ['title' => 'SurgeIQ — The Dashboard That Works For You']);
    }
}
