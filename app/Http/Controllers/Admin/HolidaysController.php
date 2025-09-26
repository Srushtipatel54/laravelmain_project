<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Services\Holidays\HolidayService;
use App\Http\Requests;


/**
 * Class HolidaysController.
 *
 * @package namespace App\Http\Controllers;
 */
class HolidaysController extends Controller
{
     protected $holidayService;
	 
    public function __construct(HolidayService $holidayService)
	{
			
        $this->holidayService = $holidayService;
    }
	
	public function create()
	{
		return view('admin.holidays.create');
	}
	public function store(Request $request)
	{
	    //print_r($request);
		//exit;
		$holidays =  $this->holidayService->store($request->all());
		
       
           flash()->success('Holidays Created.');
           return redirect('/admin/holidays');
	}
	
	
	public function listHolidays()
	{
		$holidays = $this->holidayService->listHolidays();
		return view('admin.holidays.holidays', compact('holidays'));
	}
    public function destroy($id)
    {
        $this->holidayService->destroy($id);
        flash('Holidays Deleted.')->success();
		return redirect()->back();
        
    }
	public function edit($id)
    {
        $holidays = $this->holidayService->getHolidaysById($id);
        return view('admin.holidays.edit', compact('holidays'));
    }
	
	public function update(Request $request, $id)
    {
        $msg = $this->holidayService->update($request->all(), $id);
        return redirect('/admin/holidays');
    }
    
}

