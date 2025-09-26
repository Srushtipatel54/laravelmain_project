<?php

namespace App\Services\Annaxtures;

use App\Repositories\Contracts\AnnaxtureRepository;;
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
	
    private $annaxtureRepository;

    function __construct( AnnaxtureRepository $annaxtureRepository)
    {
        $this->annaxtureRepository = $annaxtureRepository;
    }
	
	public function store($request,$id)
	{
		$fileName = $_FILES['pdf']['name'];		
		$fileSize = $_FILES['pdf']['size'];
		$fileTmpName  = $_FILES['pdf']['tmp_name'];
		$fileType = $_FILES['pdf']['type'];
		$path = "pdf/";
      
		$didUpload = move_uploaded_file($fileTmpName, $path.$fileName);
		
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
					
		$this->annaxtureRepository->create($data);			
	}
	public function listannaxtures($id)
	{
		$annaxture1 = DB::table('sops')->select('id','title')->get();
		$annaxture1 = json_decode(json_encode($annaxture1), True);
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
    return $this->annaxtureRepository->delete($id);
    
   }
	public function getannaxturesById($annaxturesId)
    {
        return $this->annaxtureRepository->find($annaxturesId);
    }
	
	public function update($request, $id)
    {
       //print_r($request);
		//exit;
           
            $data=$this->annaxtureRepository->update($request, $id);
            return 'annaxtures Updated.';

	}
	
	
}


