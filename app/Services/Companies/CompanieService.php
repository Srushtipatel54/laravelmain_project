<?php
namespace App\Services\companies;

use App\Repositories\Contracts\CompanieRepository;
use Auth;
use Illuminate\Support\Facades\DB;

class CompanieService
{
    private $companieRepository;

    function __construct(CompanieRepository $companieRepository)
    {
        $this->companieRepository = $companieRepository;		
    }
	
    function store($request)
    {		
		
		$data = array(
				 'title' => $request['title'],  
				 'address' =>$request['address'], 
				 'email' => $request['email'],  				 
				 );
			
		$this->companieRepository->create($data);
				 
		return 'success';
    }

	function listCompanies()
	{
		$listCompanies = $this->companieRepository->all();
		return $listCompanies;
	}
	
    public function findById($id)
    {
		return $this->companieRepository->find($id);
	}
	
	public function findAll()
    {
		return $this->companieRepository->all();
	}
    function update($request ,$id)
	{
        $data = array(
				 'title' => $request['title'],				 
				 'address' => $request['address'],
				 'email' => $request['email']
				 );
        $this->companieRepository->update($data,$id);
    }

   public function destroy($id)
    {
        $this->companieRepository->delete($id);
    }
}