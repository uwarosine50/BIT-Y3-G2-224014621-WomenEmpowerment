<?php

class CertificateController
{
    private Certificate $certificates;

    public function __construct(Certificate $certificates)
    {
        $this->certificates = $certificates;
    }

    public function index(): void
    {
        login_required();

        $userId = (int) $_SESSION['user']['user_id'];

        $certificates = $this->certificates->allForUser($userId);

        require __DIR__ . '/../Views/student/certificates.php';
    }
}