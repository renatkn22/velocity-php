<?php
declare(strict_types=1);

require_once __DIR__ . '/../interfaces/Publishable.php';

class Category {
    private string $name;
    private array $posts = [];

    public function __construct(string $name) {
        $this->setName($name);
    }

    public function setName(string $name): void {
        if (strlen($name) < 3) {
            throw new Exception("Category name too short");
        }
        $this->name = $name;
    }

    public function getName(): string {
        return $this->name;
    }

    public function addPost(Publishable $post): void {
        $this->posts[] = $post;
    }

    public function getPosts(): array {
        return $this->posts;
    }
}