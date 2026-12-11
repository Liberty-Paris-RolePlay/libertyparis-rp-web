<?php

namespace Azuriom\Plugin\cps\Controllers;

use Azuriom\Http\Controllers\Controller;

class CPSController extends Controller
{
    /**
     * Show the home plugin page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('cps::index');

        /**return view('shop::categories.show', [
            'category' => $category,
            'categories' => $categories,
            'goal' => $this->getMonthGoal(),
        ]);**/
    }
}
