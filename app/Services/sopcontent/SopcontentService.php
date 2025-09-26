<?php

namespace App\Services\Sopcontent;

use App\Repositories\Contracts\SopcontentRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class SopcontentService
{
	
    private $sopcontentRepository;

    function __construct( SopcontentRepository $sopcontentRepository)
    {
        $this->sopcontentRepository = $sopcontentRepository;
    }
	public function store($request,$id)
	{
		$annuxtures_id = implode(",", $request['annuxtures_id']);		
		$sopcontent = DB::table('sopcontents')->where('sop_id','=',$id)->get();
		$sopcontent = json_decode(json_encode($sopcontent), True);
		$data = array(
					'sop_id'=>$id,
					'title' =>$request['title'],
					'content'=>$request['content'],
					'order'=>$request['order'],
					'annuxtures_id'=>$annuxtures_id,
					);
					
		$this->sopcontentRepository->create($data);			
	}
	public function listsopcontent($id)
	{
		$listsopcontent = DB::table('sopcontents')->where('sop_id','=',$id)->get();
		$listsopcontent = json_decode(json_encode($listsopcontent), True);
		//print_r($listsopcontent);
		//exit;
		return $listsopcontent;
	}
	public function destroy($id)
   {
	   //print_r($id);
	   //exit;
    return $this->sopcontentRepository->delete($id);
    
   }
	public function getSopcontentById($sopcontentId)
    {
        return $this->sopcontentRepository->find($sopcontentId);
    }
	
	public function update($request, $id)
    {
        print_r($request);
		exit;
           
            $data=$this->sopcontentRepository->update($request, $id);
            return 'sopcontent Updated.';

        
	}
	
	
}


