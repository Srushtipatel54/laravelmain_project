<?php

namespace App\Services\Holidays;

use App\Repositories\Contracts\HolidaysRepository;
use App;
use Hash;
use Auth;
use App\Services\Pagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Prettus\Validator\Contracts\ValidatorInterface;
use Prettus\Validator\Exceptions\ValidatorException;


class HolidayService
{

    private $holidaysRepository;

    function __construct( HolidaysRepository $holidaysRepository)
    {
		
        $this->holidaysRepository = $holidaysRepository;
    }
	
	public function store($request)
	{
		//print_r($request);
		//exit;
		$data = array(
					'company_id' =>\Illuminate\Support\Facades\Auth::user()->company_id,
					'date' =>$request['date'],
					'title' =>$request['title'],
					
					);
					//print_r($data);
					//exit;
		$this->holidaysRepository->create($data);			
		
	}
	public function listHolidays()
	{
		$listHolidays = $this->holidaysRepository->all();
		return $listHolidays;
	}
	public function destroy($id)
   {
    $this->holidaysRepository->delete($id);
    return;
   }
   public function getHolidaysById($holidaysId)
    {
        return $this->holidaysRepository->find($holidaysId);
    }
	
	public function update($request, $id)
    {
       // print_r($request);
		//exit;
           
            $data=$this->holidaysRepository->update($request, $id);
            return 'holidays Updated.';

        
	}
	
}


