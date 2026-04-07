<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
   
        $session = session();
   
        if ($session->get('logged_in')) 
        {
            $fk_level    = $session->get('fk_level');
            $currentPath = $request->getUri()->getPath();

            switch ($fk_level) 
            {
                case 1:
                    if (strpos($currentPath, 'admin') === false) 
                    {
                        return redirect()->route('adminDashboard');
                    }
                break;

                case 2:
                    //echo "Usuario detectado de nivel 2"; exit();
                    return redirect()->route('teacherDashboard');
                break;

                case 3:
                    return redirect()->route('studentDashboard');
                break;

                default:
                    return redirect()->route('loginForm');
                break;    
            }
        }
    }

    public function after(RequestInterface $request, $response, $arguments = null)
    {
    }
}
