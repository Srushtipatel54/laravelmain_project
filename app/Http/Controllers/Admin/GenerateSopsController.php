<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\generatesop\GeneratesopService;
use App\Http\Requests;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Requests\GenerateSopCreateRequest;
use App\Http\Requests\GenerateSopUpdateRequest;
use App\Repositories\Contracts\GenerateSopRepository;
use App\Validators\GenerateSopValidator;


class GenerateSopsController extends Controller
{
	public function __construct(GeneratesopService $generatesopservice)
    {
        $this->generatesopservice = $generatesopservice;
    }
	public function listgeneratesop($id)
    {
	   $generatesop = $this->generatesopservice->listgeneratesop($id);
	   return redirect('/admin/sops');
    }
	public function viewgeneratesop($id)
    {
	   $viewgeneratesop = $this->generatesopservice->viewgeneratesop($id);
		return view('admin.generatesop.viewgeneratesop',compact('viewgeneratesop'));
    }

}
