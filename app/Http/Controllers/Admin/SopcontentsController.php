<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use App\Services\sopcontent\SopcontentService;
use App\Http\Requests;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Requests\SopcontentCreateRequest;
use App\Http\Requests\SopcontentUpdateRequest;
use App\Repositories\Contracts\SopcontentRepository;
use App\Validators\SopcontentValidator;
use Illuminate\Support\Facades\DB;
class SopcontentsController extends Controller
{
		
    public function __construct(SopcontentService $sopcontentservice)
    {
         $this->sopcontentservice = $sopcontentservice;
    }
	public function create($id)
   {
	   $annaxtures = DB::table('annaxtures')->select('id','title')->get();
	  $annaxtures = json_decode(json_encode($annaxtures), True);	  
	   $sop_id = $id;
	  return view('admin.sopcontent.create',compact('sop_id','annaxtures'));
   }
	public function store(Request $request,$id)
	{	
		
		$sopData =  $this->sopcontentservice->store($request->all(),$id);
        return redirect('/admin/sopcontent/'.$id);
	}
	public function listsopcontent($id)
   {
	   $sopcontent = $this->sopcontentservice->listsopcontent($id);
	   return view('admin.sopcontent.sopcontent', compact('sopcontent','id'));
   }
    public function destroy($id)
    {
		
        $this->sopcontentservice->destroy($id);
        flash('Sopcontet Deleted.')->success();
		return redirect()->back();
        
    }
	public function edit($id)
    {
        $sopcontent = $this->sopcontentservice->getSopcontentById($id);
        return view('admin.sopcontent.edit', compact('sopcontent'));
    }
	
	public function update(Request $request, $id)
    {
        $msg = $this->sopcontentservice->update($request->all(), $id);
        return redirect('/admin/sopcontent');
    }
    
}
