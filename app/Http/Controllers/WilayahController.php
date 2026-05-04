<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
    {
        return view('wilayah.index');
    }

    // 🔹 PROVINSI (tanpa parent)
    public function getProvinsi()
    {
        $rows = file(public_path('csv/provinces.csv'));
        $data = [];

        foreach ($rows as $index => $row) {
            if ($index == 0) continue;

            $col = str_getcsv($row, ";");

            if(count($col) < 2) continue;

            $data[] = [
                'id' => trim($col[0]),
                'name' => trim($col[1])
            ];
        }

        return response()->json($data);
    }

    // 🔹 KOTA
    public function getKota($id)
    {
        $rows = file(public_path('csv/regencies.csv'));
        $data = [];

        foreach ($rows as $index => $row) {
            if ($index == 0) continue;

            $col = str_getcsv($row, ";");

            if(count($col) < 3) continue;

            $item = [
                'id' => trim($col[0]),
                'parent' => trim($col[1]),
                'name' => trim($col[2])
            ];

            if ($item['parent'] == $id) {
                $data[] = $item;
            }
        }

        return response()->json($data);
    }

    // 🔹 KECAMATAN
    public function getKecamatan($id)
    {
        $rows = file(public_path('csv/districts.csv'));
        $data = [];

        foreach ($rows as $index => $row) {
            if ($index == 0) continue;

            $col = str_getcsv($row, ";");

            if(count($col) < 3) continue;

            $item = [
                'id' => trim($col[0]),
                'parent' => trim($col[1]),
                'name' => trim($col[2])
            ];

            if ($item['parent'] == $id) {
                $data[] = $item;
            }
        }

        return response()->json($data);
    }

    // 🔹 KELURAHAN
    public function getKelurahan($id)
    {
        $rows = file(public_path('csv/villages.csv'));
        $data = [];

        foreach ($rows as $index => $row) {
            if ($index == 0) continue;

            $col = str_getcsv($row, ";");

            if(count($col) < 3) continue;

            $item = [
                'id' => trim($col[0]),
                'parent' => trim($col[1]),
                'name' => trim($col[2])
            ];

            if ($item['parent'] == $id) {
                $data[] = $item;
            }
        }

        return response()->json($data);
    }
}