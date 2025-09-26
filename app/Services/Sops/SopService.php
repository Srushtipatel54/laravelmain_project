<?php

namespace App\Services\Sops;

use App\Repositories\Contracts\SopRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class SopService
{
    private $sopRepository;

    function __construct( SopRepository $sopRepository)
    {
        $this->sopRepository = $sopRepository;
    }
	
	public function store($request)
	{
	$emp_ids = implode(",", $request['emp_ids']);		
	$data = array(
				'title'=>$request['title'],
				'for_dep_id' =>$request['dep_ids'],
				'company_id' =>\Illuminate\Support\Facades\Auth::user()->company_id,
				'user_id' =>\Illuminate\Support\Facades\Auth::user()->id,
				'for_users'=>$emp_ids,
				);
	
	$this->sopRepository->create($data);			
		
	}
	public function listsops()
	{
		$listsops = $this->sopRepository->all();
		return $listsops;
	}
	public function destroy($id)
   {
    $this->sopRepository->delete($id);
    return;
   }
	public function getSopsById($holidaysId)
    {
        return $this->sopRepository->find($holidaysId);
    }
	
	public function update($request, $id)
	{
            $data=$this->sopRepository->update($request, $id);
            return 'sop Updated.';
	}
	
}


