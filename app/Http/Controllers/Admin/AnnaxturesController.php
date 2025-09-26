<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\annaxtures\AnnaxturesService;
use App\Http\Requests;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Requests\AnnaxtureCreateRequest;
use App\Http\Requests\AnnaxtureUpdateRequest;
use App\Repositories\Contracts\AnnaxtureRepository;
use App\Validators\AnnaxtureValidator;


class AnnaxturesController extends Controller
{
  
    public function __construct(AnnaxturesService $annaxturesservice)
    {
        $this->annaxturesservice = $annaxturesservice;
    }
	public function create($id)
   {
	   $sop_id = $id;
	  return view('admin.annaxtures.create',compact('sop_id'));
   }
   public function store(Request $request,$id)
	{	
		$sopData =  $this->annaxturesservice->store($request->all(),$id);
        return redirect('/admin/annaxtures/'.$id);
	}
	public function listannaxtures($id)
   {
	   
	   $annaxtures = $this->annaxturesservice->listannaxtures($id);
	   return view('admin.annaxtures.annaxtures', compact('annaxtures','id','title'));
   }
    public function destroy($id)
    {
		
        $this->annaxturesservice->destroy($id);
        flash('Sopcontet Deleted.')->success();
		return redirect()->back();
        
    }
	public function edit($id)
    {
        $annaxtures = $this->annaxturesservice->getannaxturesById($id);
        return view('admin.annaxtures.edit', compact('annaxtures'));
    }
	
	public function update(Request $request, $id)
    {
        $msg = $this->annaxturesservice->update($request->all(), $id);
        return redirect('/admin/annaxtures'.$id);
    }
}
