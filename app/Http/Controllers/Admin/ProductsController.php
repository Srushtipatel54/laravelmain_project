<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Products\ProductService;

class ProductsController extends Controller
{
    protected $ProductService;	 
			public function __construct(ProductService $ProductService)
			{
					
				$this->ProductService = $ProductService;
			}

            public function create()
	{
		return view('admin.products.create');
	}
	public function store(Request $request)
	{
	    // print_r($request);
		// exit;
		$products =  $this->ProductService->store($request->all());
		
       
           flash()->success('Products Created.');
           return redirect('/admin/products');
	}
	
	
	public function index()
	{
		$product = $this->ProductService->index();
		return view('admin.products.index', compact('product'));
	}

    public function destroy($id)
    {
        $this->ProductService->destroy($id);
        flash('Product Deleted.')->success();
		return redirect()->back();
        
    }
	public function edit($id)
    {
        $product = $this->ProductService->edit($id);
        return view('admin.products.edit', compact('product'));
    }
	
	public function update(Request $request, $id)
    {
        $product = $this->ProductService->update($request->all(), $id);
        return redirect('/admin/products');
    }

public function currency() {
	
	$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.apilayer.com/currency_data/live?source=INR&currencies=USD",
  CURLOPT_HTTPHEADER => array(
    "Content-Type: text/plain",
    "apikey: AnZJWcA9ZxOUu8w2vTRvCLoxX1hea7ru"
  ),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET"
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

	 }
  
	}

