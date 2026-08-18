<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StatModel;

class Stats extends BaseController
{
    public function edit()
    {
        $stat = model(StatModel::class)->first();

        return view('admin/stats/form', [
            'title' => 'Company Stats',
            'stat'  => $stat,
        ]);
    }

    public function update()
    {
        $model = model(StatModel::class);
        $stat  = $model->first();
        $data  = [
            'years_experience'   => $this->request->getPost('years_experience'),
            'happy_families'     => $this->request->getPost('happy_families'),
            'completed_projects' => $this->request->getPost('completed_projects'),
            'ongoing_projects'   => $this->request->getPost('ongoing_projects'),
            'land_delivered'     => $this->request->getPost('land_delivered'),
        ];

        if ($stat) {
            $model->update($stat['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/stats')->with('success', 'Stats updated.');
    }
}
