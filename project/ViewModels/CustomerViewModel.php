<?php
require_once __DIR__ . '/BaseViewModel.php';
class CustomerViewModel extends BaseViewModel {
    public function handle(string $action,array $input,int $id=0):string{
        $message='';if($action==='save'&&$_SERVER['REQUEST_METHOD']==='POST'){$d=['name'=>trim($input['name']??''),'phone'=>trim($input['phone']??''),'email'=>trim($input['email']??''),'address'=>trim($input['address']??'')];if(!$d['name']||!$d['phone'])$message='Nama dan nomor telepon wajib diisi.';else{$id?$this->model->update($id,$d):$this->model->create($d);header('Location: index.php?entity=customers&message='.urlencode('Pelanggan berhasil disimpan.'));exit;}}
        if($action==='delete'&&$id){try{$this->model->delete($id);$message='Pelanggan berhasil dihapus.';}catch(PDOException $e){$message='Pelanggan tidak dapat dihapus karena memiliki pesanan.';}}
        if($action==='form'){$r=$id?$this->model->find($id):['name'=>'','phone'=>'','email'=>'','address'=>''];return $this->layout($this->renderTemplate('customer_form.html',['form_title'=>$id?'Edit Pelanggan':'Tambah Pelanggan','id'=>$id,'name'=>$this->e($r['name']??''),'phone'=>$this->e($r['phone']??''),'email'=>$this->e($r['email']??''),'address'=>$this->e($r['address']??'')]),$message);}
        $rows='';foreach($this->model->all() as $r)$rows.=$this->renderTemplate('customer_row.html',['id'=>$r['id'],'name'=>$this->e($r['name']),'phone'=>$this->e($r['phone']),'email'=>$this->e($r['email']),'address'=>$this->e($r['address'])]);return $this->layout($this->renderTemplate('customer_list.html',['rows'=>$rows?:'<tr><td colspan="6" class="empty">Belum ada pelanggan.</td></tr>']),$message?:($input['message']??''));
    }
}
