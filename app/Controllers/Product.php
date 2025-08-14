<?php namespace App\Controllers;

use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $data['products'] = $model->findAll();
        return view('products/index', $data);
    }

    public function create()
    {
        return view('products/create');
    }

    public function store()
    {
        $model = new ProductModel();

        $attributes = [
            'brand'   => $this->request->getPost('brand'),
            'ram'     => $this->request->getPost('ram'),
            'storage' => $this->request->getPost('storage')
        ];

        $model->insert([
            'name'       => $this->request->getPost('name'),
            'attributes' => json_encode($attributes)
        ]);

        return redirect()->to('/product');
    }

    public function edit($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return redirect()->to('/product');
        }

        $product['attributes'] = json_decode($product['attributes'], true);

        return view('products/edit', ['product' => $product]);
    }

    public function update($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return redirect()->to('/product');
        }

        $attributes = [
            'brand'   => $this->request->getPost('brand'),
            'ram'     => $this->request->getPost('ram'),
            'storage' => $this->request->getPost('storage')
        ];

        $model->update($id, [
            'name'       => $this->request->getPost('name'),
            'attributes' => json_encode($attributes)
        ]);

        return redirect()->to('/product');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if ($product) {
            $model->delete($id);
        }

        return redirect()->to('/product');
    }

      public function search()
{
    $term = $this->request->getGet('term');
    $productModel = new \App\Models\ProductModel();

    if ($term) {
       
        $products = $productModel->groupStart()
                        ->like('name', $term)
                        ->orLike('attributes', $term)
                        ->groupEnd()
                        ->findAll();
    } else {
        $products = $productModel->findAll();
    }

    if(count($products) > 0){
        foreach($products as $p){
            $attr = json_decode($p['attributes'], true);
            echo "<tr>
                    <td>{$p['id']}</td>
                    <td>{$p['name']}</td>
                    <td>
                        <ul class='list-unstyled mb-0'>
                            <li><strong>Brand:</strong> {$attr['brand']}</li>
                            <li><strong>RAM:</strong> {$attr['ram']}</li>
                            <li><strong>Storage:</strong> {$attr['storage']}</li>
                        </ul>
                    </td>
                    <td>
                        <div class='d-flex gap-2'>
                            <a href='/ci4/public/index.php/product/edit/{$p['id']}' class='btn btn-sm btn-warning'>
                                <i class='bi bi-pencil'></i> Edit
                            </a>
                            <a href='/ci4/public/index.php/product/delete/{$p['id']}' 
                               class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this product?\")'>
                                <i class='bi bi-trash'></i> Delete
                            </a>
                        </div>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr>
                <td colspan='4' class='text-center'>No products found</td>
              </tr>";
    }
}


}
