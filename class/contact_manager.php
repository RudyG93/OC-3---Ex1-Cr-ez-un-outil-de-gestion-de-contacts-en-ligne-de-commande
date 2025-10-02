<?php

declare(strict_types=1);

require_once 'contact.php';
require_once 'dbconnect.php';
require_once 'contact_manager.php';

class ContactManager
{
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM contact');
        $contacts = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $contacts[] = new Contact($row['id'], $row['name'], $row['email'], $row['phone_number']);
        }
        return $contacts;
    }

    public function findById(int $id): ?Contact
    {
        $stmt = $this->db->prepare('SELECT * FROM contact WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($row) {
            return new Contact($row['id'], $row['name'], $row['email'], $row['phone_number']);
        }
        return null;
    }

    public function create(Contact $contact): void
    {
        $stmt = $this->db->prepare('INSERT INTO contact (name, email, phone_number) VALUES (:name, :email, :phone_number)');
        $stmt->execute([
            'name' => $contact->getName(),
            'email' => $contact->getEmail(),
            'phone_number' => $contact->getPhoneNumber()
        ]);
    }

    public function modify(Contact $contact): void
    {
        $stmt = $this->db->prepare('UPDATE contact SET name = :name, email = :email, phone_number = :phone_number WHERE id = :id');
        $stmt->execute([
            'id' => $contact->getId(),
            'name' => $contact->getName(),
            'email' => $contact->getEmail(),
            'phone_number' => $contact->getPhoneNumber()
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM contact WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
