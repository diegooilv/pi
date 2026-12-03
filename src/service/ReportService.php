<?php
class ReportService
{
    private const CATEGORIES = [
        'post' => [
            'adult-content' => 'Conteúdo adulto (+18)',
            'hate-speech' => 'Racismo / Discriminação / Preconceito',
            'misinformation' => 'Desinformação',
        ],
        'material' => [
            'adult-content' => 'Conteúdo adulto (+18)',
            'hate-speech' => 'Racismo / Discriminação / Preconceito',
            'misinformation' => 'Desinformação',
            'spam' => 'Spam ou conteúdo enganoso',
            'unsafe-link' => 'Link malicioso ou inseguro',
        ],
    ];

    private $postModel;
    private $materialModel;
    private $userModel;
    private $reportModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->materialModel = new MaterialModel();
        $this->userModel = new UserModel();
        $this->reportModel = new ReportModel();
    }

    public function getRecentPostReports($limit = 30, $offset = 0)
    {
        return $this->reportModel->findReportedPosts($limit, $offset);
    }

    public function getRecentMaterialReports($limit = 30, $offset = 0)
    {
        return $this->reportModel->findReportedMaterials($limit, $offset);
    }

    public function countReportedPosts()
    {
        return $this->reportModel->countReportedPosts();
    }

    public function countReportedMaterials()
    {
        return $this->reportModel->countReportedMaterials();
    }

    public function getMaterial($id)
    {
        return $this->materialModel->findById($id);
    }

    public function getPost($id)
    {
        return $this->postModel->findById($id);
    }

    public function getAuthor($id)
    {
        return $this->userModel->findById($id);
    }

    public function getCategories($type)
    {
        return self::CATEGORIES[$type] ?? [];
    }

    public function createReport($userId, $type, $contentId, $category, $description)
    {
        $categories = self::CATEGORIES[$type] ?? null;
        $description = trim($description);
        $descriptionLength = preg_match_all('/./us', $description);

        if (
            !in_array($type, ['post', 'material'], true) ||
            $categories === null ||
            !isset($categories[$category]) ||
            $description === '' ||
            $descriptionLength === false ||
            $descriptionLength > 2000
        ) {
            throw new InvalidArgumentException('Invalid report data.');
        }

        $reason = $categories[$category] . "\n" . $description;

        return $this->reportModel->createReport($type, $userId, $contentId, $reason);
    }
}