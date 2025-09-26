<?php

namespace App\Services\Streamingassets;

use App\Repositories\Contracts\StreamingAssetRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class AnnaxturesService
{
	
    private $streamingAssetRepository;

    function __construct( StreamingAssetRepository $streamingAssetRepository)
    {
        $this->streamingAssetRepository = $streamingAssetRepository;
    }
	
	public function store($request,$id)
	{
		
		if(!isset($request['pdf']))
		{
			$request['pdf'] = "";
		}
	
		$annaxtures = DB::table('annaxtures')->where('sop_id','=',$id)->get();
		$annaxtures = json_decode(json_encode($annaxtures), True);
		$data = array(
					'sop_id'=>$id,
					'title' =>$request['title'],
					'content'=>$request['content'],
					'pdf'=>$request['pdf'],			
					);
					
		$this->streamingAssetRepository->create($data);			
	}
	public function listannaxtures($id)
	{
		$listannaxtures = DB::table('annaxtures')->where('sop_id','=',$id)->get();
		$listannaxtures = json_decode(json_encode($listannaxtures), True);
		//print_r($listannaxtures);
		//exit;
		return $listannaxtures;
	}
	public function destroy($id)
   {
	   //print_r($id);
	   //exit;
    return $this->streamingAssetRepository->delete($id);
    
   }
	public function getannaxturesById($annaxturesId)
    {
        return $this->streamingAssetRepository->find($annaxturesId);
    }
	
	public function update($request, $id)
    {
       print_r($request);
		exit;
           
            $data=$this->streamingAssetRepository->update($request, $id);
            return 'annaxtures Updated.';

	}
	
	
}


