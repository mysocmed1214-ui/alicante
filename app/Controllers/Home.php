<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function maintenance()
{
    return view('maintenance_view');
}

}
