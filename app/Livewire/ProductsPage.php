<?php

namespace App\Livewire;
use Livewire\Attributes\Title;
use App\Models\Produk;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Products - DCodeMania')]
class ProductsPage extends Component
{
    use WithPagination;

    public function render(){
        $productQuery = Produk::query()->where('is_active',1);
        return view('livewire.products-page',[
            'products' => $productQuery->paginate(6)
        ]);
    }
}
