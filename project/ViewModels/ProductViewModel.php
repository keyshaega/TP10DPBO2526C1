<?php
require_once __DIR__ . '/BaseViewModel.php';
class ProductViewModel extends BaseViewModel {
    private object $categories;
    public function __construct(object $model, object $categories) { parent::__construct($model,'products','Produk','product'); $this->categories=$categories; }
    private function categoryOptions(int $selected=0): string { $out=''; foreach($this->categories->all() as $c) $out.='<option value="'.$c['id'].'" '.((int)$c['id']===$selected?'selected':'').'>'.$this->e($c['name']).'</option>'; return $out; }
    public function handle(string $action, array $input, int $id = 0): string {
        $message='';
        if($action==='save' && $_SERVER['REQUEST_METHOD']==='POST'){
            $data=['category_id'=>(int)($input['category_id']??0),'name'=>trim($input['name']??''),'price'=>(float)($input['price']??0),'stock'=>(int)($input['stock']??0),'description'=>trim($input['description']??'')];
            if(!$data['name'] || $data['category_id']<1 || $data['price']<0 || $data['stock']<0) $message='Lengkapi data produk dengan benar.';
            else {$id?$this->model->update($id,$data):$this->model->create($data);header('Location: index.php?entity=products&message='.urlencode('Produk berhasil disimpan.'));exit;}
        }
        if($action==='delete'&&$id){try{$this->model->delete($id);$message='Produk berhasil dihapus.';}catch(PDOException $e){$message='Produk tidak dapat dihapus karena sudah tercatat dalam pesanan.';}}
        if($action==='form'){$r=$id?$this->model->find($id):['category_id'=>0,'name'=>'','price'=>'','stock'=>'','description'=>''];return $this->layout($this->renderTemplate('product_form.html',['form_title'=>$id?'Edit Produk':'Tambah Produk','id'=>$id,'category_options'=>$this->categoryOptions((int)($r['category_id']??0)),'name'=>$this->e($r['name']??''),'price'=>$this->e($r['price']??''),'stock'=>$this->e($r['stock']??''),'description'=>$this->e($r['description']??'')]),$message);}
        $rows='';foreach($this->model->allWithCategory() as $r)$rows.=$this->renderTemplate('product_row.html',['id'=>$r['id'],'name'=>$this->e($r['name']),'category'=>$this->e($r['category_name']),'price'=>number_format((float)$r['price'],0,',','.'),'stock'=>$r['stock']]);
        return $this->layout($this->renderTemplate('product_list.html',['rows'=>$rows?:'<tr><td colspan="6" class="empty">Belum ada produk.</td></tr>']),$message?:($input['message']??''));
    }
}
