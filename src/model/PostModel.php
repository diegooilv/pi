<?php

class PostModel
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function create($authorId, $categoryId, $title, $body, $image, $readingTime, $status = 'published')
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO posts (author_id, category_id, title, body, image, reading_time, status)
             VALUES (?,?,?,?,?,?,?)'
        );

        $stmt->execute([
            $authorId,
            $categoryId,
            $title,
            $body,
            $image,
            $readingTime,
            $status
        ]);

        return $this->pdo->lastInsertId();
    }

    public function findById($id)
    {
        $sql = "
    SELECT 
        posts.*,
        categories.name AS category_name,
        users.name AS author_name,
        users.username AS author_username
    FROM posts
    INNER JOIN categories ON categories.id = posts.category_id
    INNER JOIN users ON users.id = posts.author_id
    WHERE posts.id = :id
      AND posts.deleted_at IS NULL
    LIMIT 1
";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        return $post ?: null;
    }

    public function findByAuthor($authorId, $limit = 10, $offset = 0)
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM posts WHERE author_id = ? AND deleted_at IS NULL ORDER BY created_at DESC LIMIT ? OFFSET ?'
        );

        $stmt->bindValue(1, (int) $authorId, PDO::PARAM_INT);
        $stmt->bindValue(2, (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCategory($categoryId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM posts WHERE category_id = ? AND deleted_at IS NULL'
        );

        $stmt->execute([$categoryId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAll($status = null)
    {
        if ($status) {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM posts WHERE status = ? AND deleted_at IS NULL ORDER BY created_at DESC'
            );

            $stmt->execute([$status]);
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM posts WHERE deleted_at IS NULL ORDER BY created_at DESC'
            );

            $stmt->execute();
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPosts($numberOfPosts = 10, $offset = 0)
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM posts WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT ? OFFSET ?'
        );

        $stmt->bindValue(1, (int) $numberOfPosts, PDO::PARAM_INT);
        $stmt->bindValue(2, (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findLatestPosts($numberOfPosts = 10)
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM posts WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT ?'
        );

        $stmt->bindValue(1, (int) $numberOfPosts, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findForAdmin($limit, $offset)
    {
        $stmt = $this->pdo->prepare(
            'SELECT posts.id, posts.title, posts.status, posts.created_at, posts.deleted_at,
                    users.username AS author_username
             FROM posts
             INNER JOIN users ON users.id = posts.author_id
             ORDER BY posts.created_at DESC
             LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countForAdmin(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
    }

    public function update($id, $data)
    {
        $allowedColumns = ['title', 'body', 'image', 'reading_time', 'status', 'category_id'];
        $fields = [];
        $values = [];

        foreach ($data as $column => $value) {
            if (!in_array($column, $allowedColumns, true)) {
                throw new InvalidArgumentException('Invalid post column.');
            }

            $fields[] = "{$column} = ?";
            $values[] = $value;
        }

        if ($fields === []) {
            throw new InvalidArgumentException('No post data to update.');
        }

        $values[] = $id;

        $sql = "UPDATE posts SET " . implode(', ', $fields) . " WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($values);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public function toggleStatus($id, $published)
    {
        if ($published) {
            $stmt = $this->pdo->prepare(
                'UPDATE posts
                 SET status = ?, deleted_at = NULL
                 WHERE id = ?'
            );

            $stmt->execute(['published', $id]);
        } else {
            $stmt = $this->pdo->prepare(
                'UPDATE posts
                 SET status = ?
                 WHERE id = ?'
            );

            $stmt->execute(['archived', $id]);
        }

        return $stmt->rowCount() > 0;
    }

    public function softDelete($id)
    {
        $stmt = $this->pdo->prepare(
            'UPDATE posts SET deleted_at = NOW() WHERE id = ?'
        );

        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public function restore($id)
    {
        $stmt = $this->pdo->prepare(
            'UPDATE posts SET deleted_at = NULL WHERE id = ?'
        );

        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public function getNumberPosts()
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) as total FROM posts WHERE deleted_at IS NULL'
        );

        $stmt->execute();

        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getPostsByAuthor($authorId)
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM posts WHERE author_id = ? AND deleted_at IS NULL ORDER BY created_at DESC'
        );

        $stmt->execute([$authorId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function editPost($id, $data)
    {
        return $this->update($id, $data);
    }
}
