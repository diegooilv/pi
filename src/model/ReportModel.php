<?php

class ReportModel
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function findReportedPosts($limit = 30, $offset = 0)
    {
        $stmt = $this->pdo->prepare(
            'SELECT reports_posts.id AS report_id, reports_posts.reason, reports_posts.created_at,
                    reporter.username AS reporter_username, posts.id AS content_id, posts.title AS content_title,
                    author.username AS author_username
             FROM reports_posts
             INNER JOIN users AS reporter ON reporter.id = reports_posts.user_id
             INNER JOIN posts ON posts.id = reports_posts.post_id
             INNER JOIN users AS author ON author.id = posts.author_id
             WHERE posts.deleted_at IS NULL
             ORDER BY reports_posts.created_at DESC
             LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findReportedMaterials($limit = 30, $offset = 0)
    {
        $stmt = $this->pdo->prepare(
            'SELECT reports_materials.id AS report_id, reports_materials.reason, reports_materials.created_at,
                    reporter.username AS reporter_username, materials.id AS content_id, materials.title AS content_title,
                    author.username AS author_username
             FROM reports_materials
             INNER JOIN users AS reporter ON reporter.id = reports_materials.user_id
             INNER JOIN materials ON materials.id = reports_materials.material_id
             INNER JOIN users AS author ON author.id = materials.author_id
             WHERE materials.deleted_at IS NULL
             ORDER BY reports_materials.created_at DESC
             LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countReportedPosts()
    {
        $stmt = $this->pdo->query(
            'SELECT COUNT(*)
             FROM reports_posts
             INNER JOIN posts ON posts.id = reports_posts.post_id
             WHERE posts.deleted_at IS NULL'
        );

        return (int) $stmt->fetchColumn();
    }

    public function countReportedMaterials()
    {
        $stmt = $this->pdo->query(
            'SELECT COUNT(*)
             FROM reports_materials
             INNER JOIN materials ON materials.id = reports_materials.material_id
             WHERE materials.deleted_at IS NULL'
        );

        return (int) $stmt->fetchColumn();
    }

    public function createReport($type, $userId, $contentId, $reason)
    {
        $tables = [
            'post' => ['reports_posts', 'post_id'],
            'material' => ['reports_materials', 'material_id'],
        ];
        if (!isset($tables[$type])) {
            throw new InvalidArgumentException('Invalid report type.');
        }

        [$table, $contentColumn] = $tables[$type];
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$table} (user_id, {$contentColumn}, reason) VALUES (?, ?, ?)"
        );

        try {
            $stmt->execute([$userId, $contentId, $reason]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                return false;
            }

            throw $e;
        }

        return true;
    }

    public function dismissReport($type, $reportId)
    {
        $tables = [
            'post' => 'reports_posts',
            'material' => 'reports_materials',
        ];
        if (!isset($tables[$type])) {
            throw new InvalidArgumentException('Invalid report type.');
        }

        $stmt = $this->pdo->prepare('DELETE FROM ' . $tables[$type] . ' WHERE id = ?');
        $stmt->execute([$reportId]);

        return $stmt->rowCount() > 0;
    }
}
