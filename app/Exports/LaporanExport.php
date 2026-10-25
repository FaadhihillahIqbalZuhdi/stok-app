<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanExport implements FromView
{
    protected $menu;
    protected $data;

    public function __construct($menu, $data)
    {
        $this->menu = $menu;
        $this->data = $data;
    }

    public function view(): View
    {
        return view("laporan.{$this->menu}.excel", [
            'data' => $this->data,
            'menu' => $this->menu,
        ]);
    }
}