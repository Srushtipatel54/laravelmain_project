<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Http\Requests;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Requests\SopCreateRequest;
use App\Http\Requests\SopUpdateRequest;
use App\Services\Sops\SopService;
use App\Repositories\Contracts\SopRepository;
use Illuminate\Support\Facades\DB;

class SopsController extends Controller
{
   
    public function __construct(SopService $sopService)
    {
         $this->sopService = $sopService;
       
    }

   public function create()
   {	
      $departments=DB::table('departments')->select('id','name')->get();
	  $departments = json_decode(json_encode($departments), True); 
	  $employees = DB::table('employees')->select('id','name')->get();
	  $employees = json_decode(json_encode($employees), True); 
	  return view('admin.sops.create',compact('employees','departments'));
   }
   public function store(Request $request)
	{	
			
		$sopData =  $this->sopService->store($request->all());
        
		return redirect('/admin/sops');
	}
   public function listsops()
   {
	   $sops = $this->sopService->listsops();
		return view('admin.sops.sops', compact('sops'));
   }
    public function destroy($id)
    {
        $this->sopService->destroy($id);
        flash('Sop Deleted.')->success();
		return redirect()->back();
        
    }
	public function edit($id)
    {
		$departments=DB::table('departments')->select('id','name')->get();
	  $departments = json_decode(json_encode($departments), True); 
	  $employees = DB::table('employees')->select('id','name')->get();
	  $employees = json_decode(json_encode($employees), True); 
        $sops = $this->sopService->getSopsById($id);
        return view('admin.sops.edit', compact('sops','departments','employees'));
    }
	
	public function update(Request $request, $id)
    {
        $msg = $this->sopService->update($request->all(), $id);
        return redirect('/admin/sops');
    }
}
