<?php
// Le Thu Phuong | 23070512 | Homework 11 | 2026-12-06
namespace App\Controllers;

use App\Models\ContactModel;
use PDOException;

final class ContactController
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    public function index(): void
    {
        $search = text_input($_GET, 'q');
        if (length_of($search) > 150) $search = '';
        $sort = text_input($_GET, 'sort', 'name');
        if (!in_array($sort, ['name','email','phone','group','created'], true)) $sort = 'name';
        $dir = text_input($_GET, 'dir', 'asc') === 'desc' ? 'desc' : 'asc';
        $contacts = $this->model->all($search, $sort, $dir);
        $this->view('contacts/index', 'All contacts', compact('contacts','search','sort','dir') + $this->model->statistics());
    }

    public function create(): void
    {
        $data = ['name'=>'','email'=>'','phone'=>'','group_name'=>'General','notes'=>''];
        $this->view('contacts/create', 'Add contact', ['data'=>$data, 'errors'=>[]], 'add');
    }

    public function store(): void
    {
        verify_csrf();
        $data = $this->input();
        $errors = $this->validate($data);
        if (!$errors) {
            try {
                $this->model->insert($data);
                flash('Contact added successfully!');
                redirect();
            } catch (PDOException $ex) {
                if (!$this->isDuplicate($ex)) throw $ex;
                $errors['email'] = 'This email is already in your contacts.';
            }
        }
        $this->view('contacts/create', 'Add contact', compact('data','errors'), 'add');
    }

    public function edit(): void
    {
        $id = contact_id();
        $contact = $this->requireContact($id);
        $data = [];
        foreach (['name','email','phone','group_name','notes'] as $key) {
            $data[$key] = (string)($contact[$key] ?? '');
        }
        $this->view('contacts/edit', 'Edit contact', ['data'=>$data, 'errors'=>[], 'id'=>$id]);
    }

    public function update(): void
    {
        verify_csrf();
        $id = contact_id();
        $this->requireContact($id);
        $data = $this->input();
        $errors = $this->validate($data, $id);
        if (!$errors) {
            try {
                $affected = $this->model->update($id, $data);
                // Unchanged values also produce zero affected rows.
                if ($affected === 0) $this->requireContact($id);
                flash('Contact updated successfully!');
                redirect();
            } catch (PDOException $ex) {
                if (!$this->isDuplicate($ex)) throw $ex;
                $errors['email'] = 'This email is already in your contacts.';
            }
        }
        $this->view('contacts/edit', 'Edit contact', compact('data','errors','id'));
    }

    public function delete(): void
    {
        $id = contact_id();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            if ($id === null) $this->requireContact($id);
            $affected = $this->model->delete($id);
            if ($affected === 0) flash('This contact has already been removed.', 'warning');
            else flash('Contact deleted successfully!');
            redirect();
        }
        $contact = $this->requireContact($id);
        $this->view('contacts/delete', 'Delete contact', compact('contact','id'));
    }

    private function requireContact(?int $id): array
    {
        $contact = $id === null ? null : $this->model->find($id);
        if ($contact === null) {
            http_response_code(404);
            $this->view('error', 'Contact not found', ['detail'=>'This contact may have been deleted or the ID is invalid.']);
            exit;
        }
        return $contact;
    }

    private function input(): array
    {
        $data = [];
        foreach (['name','email','phone','group_name','notes'] as $key) {
            $data[$key] = text_input($_POST, $key);
        }
        return $data;
    }

    private function validate(array $data, ?int $id = null): array
    {
        $errors = [];
        if ($data['name'] === '' || length_of($data['name']) > 100) $errors['name'] = 'Enter a name of 1–100 characters.';
        if (length_of($data['email']) > 150 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address (up to 150 characters).';
        } elseif ($this->model->emailExists($data['email'], $id)) {
            $errors['email'] = 'This email is already in your contacts.';
        }
        if (length_of($data['phone']) > 20 || ($data['phone'] !== '' && !preg_match('/^[0-9+().\-\s]+$/D', $data['phone']))) {
            $errors['phone'] = 'Use up to 20 characters: digits, spaces, +, -, parentheses or dots.';
        }
        if (!in_array($data['group_name'], GROUPS, true)) $errors['group_name'] = 'Choose a valid group.';
        if (length_of($data['notes']) > 2000) $errors['notes'] = 'Notes must contain at most 2,000 characters.';
        return $errors;
    }

    private function isDuplicate(PDOException $ex): bool
    {
        return (int)($ex->errorInfo[1] ?? 0) === 1062;
    }

    private function view(string $name, string $title, array $viewData = [], string $active = 'list'): void
    {
        $template = dirname(__DIR__) . '/views/' . $name . '.php';
        extract($viewData, EXTR_SKIP);
        require dirname(__DIR__) . '/views/layout.php';
    }
}
