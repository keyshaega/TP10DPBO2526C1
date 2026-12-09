<?php
require_once __DIR__ . '/BaseViewModel.php';
class CategoryViewModel extends BaseViewModel {
    public function handle(string $action, array $input, int $id = 0): string {
        $message = '';
        if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = ['name' => trim($input['name'] ?? ''), 'description' => trim($input['description'] ?? '')];
            if ($data['name'] === '') $message = 'Nama kategori wajib diisi.';
            else { $id ? $this->model->update($id, $data) : $this->model->create($data); header('Location: index.php?entity=categories&message=' . urlencode('Kategori berhasil disimpan.')); exit; }
        }
        if ($action === 'delete' && $id) {
            try { $this->model->delete($id); $message = 'Kategori berhasil dihapus.'; }
            catch (PDOException $e) { $message = 'Kategori tidak dapat dihapus karena masih digunakan produk.'; }
        }
        if ($action === 'form') {
            $row = $id ? $this->model->find($id) : ['name'=>'','description'=>''];
            return $this->layout($this->renderTemplate('category_form.html', ['form_title'=>$id?'Edit Kategori':'Tambah Kategori','id'=>$id,'name'=>$this->e($row['name'] ?? ''),'description'=>$this->e($row['description'] ?? '')]), $message);
        }
        $rows = '';
        foreach ($this->model->all() as $row) $rows .= $this->renderTemplate('category_row.html', ['id'=>$row['id'],'name'=>$this->e($row['name']),'description'=>$this->e($row['description'])]);
        return $this->layout($this->renderTemplate('category_list.html', ['rows'=>$rows ?: '<tr><td colspan="4" class="empty">Belum ada kategori.</td></tr>']), $message ?: ($input['message'] ?? ''));
    }
}
