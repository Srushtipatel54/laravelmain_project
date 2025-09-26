<?php

namespace App\Services\Products;

use App\Repositories\Contracts\ProductRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use App\Validators\ProductValidator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class ProductService
{

    private $validator, $ProductRepository;
    

    function __construct(ProductValidator $ProductValidator, ProductRepository $ProductRepository)
    {
        $this->ProductRepository = $ProductRepository;
        $this->validator = $ProductValidator;
    }

    public function store($request)
	{
        $validator = Validator::make($request,[
            'productname' => 'required',
            
        ]);
		//print_r($request);
		//exit;
		$data = array(
					// 'company_id' =>\Illuminate\Support\Facades\Auth::user()->company_id,
					'productname' =>$request['productname'],
					'description' =>$request['description'],
					
					);
					// print_r($data);
					// exit;
		$this->ProductRepository->create($data);			
		
	}
	public function index()
	{
		$product = $this->ProductRepository->all();
		return $product;
	}
	public function destroy($id)
   {
    $this->ProductRepository->delete($id);
    return;
   }
   public function edit($id)
    {
        return $this->ProductRepository->find($id);
    }
	
	public function update($request, $id)
    {
       // print_r($request);
		//exit;
           
            $data=$this->ProductRepository->update($request, $id);
            return 'Product Updated.';

        
	}

}
