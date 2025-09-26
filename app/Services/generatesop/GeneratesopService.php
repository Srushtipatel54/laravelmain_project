<?php

namespace App\Services\Generatesop;

use App\Repositories\Contracts\GenerateSopRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class GeneratesopService
{
	
    private $generateSopRepository;

    function __construct( GenerateSopRepository $generateSopRepository)
    {
        $this->generateSopRepository = $generateSopRepository;
    }
    public function store($request,$id)
	{
		
		$sops=DB::table('sops')->select('id')->get();
	    $sops = json_decode(json_encode($sops), True);
		
		$data = array(
					'sop_id'=>$sops,
					'content' =>$request['content'],
					'revision_no'=>$request['revision_no'],
					'generated_date'=>$request['generated_date'],			
					'applicable_date'=>$request['applicable_date'],
					'annuxtures_id'=>$request['annuxtures_id'],
					);
					
		$this->generateSopRepository->create($data);			
	}
	public function listgeneratesop($id)
	{
		$sop_title = DB::table('sops')->select('title')->where('id','=',$id)->get();
		$sop_title = json_decode(json_encode($sop_title), True);
		$sop_title = $sop_title[0]['title'];
		
		$sop_content = DB::table('sopcontents')->select('annuxtures_id','title','content')->where('sop_id','=',$id)->get();
		$sop_content = json_decode(json_encode($sop_content), True);
		$sop_content_json = json_encode($sop_content);
		
		$sop_annaxtures = DB::table('annaxtures')->select('id','title','content','pdf')->where('sop_id','=',$id)->get();
		$sop_annaxtures = json_decode(json_encode($sop_annaxtures), True);
		$sop_annaxtures_json = json_encode($sop_annaxtures);
		
		$data = array(
					'sop_id'=>$id,
					'content' =>$sop_content_json,
					'revision_no'=>"01",
					'generated_date'=>date('Y:m:d'),			
					'applicable_date'=>date('Y:m:d'),
					'training_done' => "0",
					'annuxtures'=>$sop_annaxtures_json,
					);
		$this->generateSopRepository->create($data);	
	}
	public function viewgeneratesop($id)
	{
		$sops_data=DB::table('sops')->select('title')->where('id','=',$id)->get();
		$sops_data=json_decode(json_encode($sops_data), True);
		$sops_data=$sops_data[0]['title'];
		
		$generatesopData=DB::table('generatesops')->select('content','annuxtures','revision_no')->where('sop_id','=',$id)->get();
		$generatesopData = json_decode(json_encode($generatesopData), True);
		//echo"<pre>";print_r($sops_data);exit;
		$stdArray = array();
		foreach($generatesopData as $rawData)
		{	
			$sop_content = json_decode($rawData['content'], true);
			$annuatures_data = json_decode($rawData['annuxtures'], true);
			foreach($sop_content as $subcontentData=>$value)
			{				
				foreach($annuatures_data as $data)
				{
					if($value['annuxtures_id'] == $data['id'])
					{
						$value['anx_title'] = $data['title'];
						$value['anx_content'] = $data['content'];
						$value['anx_pdf'] = $data['pdf'];
					}
				}
				//$value['revision_no'] = $rawData['revision_no'];
				//$value['sop_title'] =$sops_data;
				$stdArray[] = $value;
			}
			$stdArray['revision_no'] = $rawData['revision_no'];
		}
		$stdArray['sop_title'] =$sops_data;
		return $stdArray;
	}
}


