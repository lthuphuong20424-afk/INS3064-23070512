<?php
// Le Thu Phuong | 23070512 | Homework 11 | 2026-12-06
namespace App\Models;

final class ContactModel extends Model
{
    private const SORT_COLUMNS = [
        'name' => 'name', 'email' => 'email', 'phone' => 'phone',
        'group' => 'group_name', 'created' => 'created_at',
    ];

    public function all(string $search, string $sort, string $direction): array
    {
        $sql = 'SELECT id, name, email, phone, group_name, created_at FROM contacts';
        $params = [];
        if ($search !== '') {
            $sql .= " WHERE (name LIKE :name_search ESCAPE '!' OR email LIKE :email_search ESCAPE '!')";
            $pattern = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $params = ['name_search' => $pattern, 'email_search' => $pattern];
        }
        // SQL identifiers cannot be bound. Only fixed allow-listed values are used.
        $sql .= ' ORDER BY ' . (self::SORT_COLUMNS[$sort] ?? 'name')
            . ($direction === 'desc' ? ' DESC' : ' ASC') . ', id ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function statistics(): array
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM contacts');
        $stmt->execute();
        $total = (int)$stmt->fetchColumn();
        $stmt = $this->db->prepare('SELECT group_name, COUNT(*) AS total FROM contacts GROUP BY group_name');
        $stmt->execute();
        $work = $friends = 0;
        foreach ($stmt->fetchAll() as $group) {
            if ($group['group_name'] === 'Work') $work = (int)$group['total'];
            if ($group['group_name'] === 'Friends') $friends = (int)$group['total'];
        }
        return compact('total', 'work', 'friends');
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, email, phone, group_name, notes, created_at, updated_at FROM contacts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT id FROM contacts WHERE email = :email';
        $params = ['email' => $email];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }

    public function insert(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO contacts (name,email,phone,group_name,notes) VALUES (:name,:email,:phone,:group_name,:notes)');
        $stmt->execute($data);
    }

    public function update(int $id, array $data): int
    {
        $stmt = $this->db->prepare('UPDATE contacts SET name=:name,email=:email,phone=:phone,group_name=:group_name,notes=:notes WHERE id=:id');
        $stmt->execute($data + ['id' => $id]);
        return $stmt->rowCount();
    }

    public function delete(int $id): int
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }
}
