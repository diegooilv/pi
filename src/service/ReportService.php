<?php
class ReportService
{
    private PostModel $postModel;
    private UserModel $userModel;
    private ReportModel $reportModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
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
        //

    }
    //
    public function getPost($id)
    {
        return $this->postModel->findById($id);
    }

    public function getAuthor($id)
    {
        return $this->userModel->findById($id);
    }
}