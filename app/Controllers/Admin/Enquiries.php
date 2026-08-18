<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EnquiryModel;

class Enquiries extends BaseController
{
    public function index()
    {
        return view('admin/enquiries/index', [
            'title'     => 'Enquiries / Leads',
            'enquiries' => model(EnquiryModel::class)->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function status($id)
    {
        $status = $this->request->getPost('status');
        model(EnquiryModel::class)->update($id, ['status' => $status]);

        return redirect()->to('/admin/enquiries')->with('success', 'Enquiry status updated.');
    }

    public function delete($id)
    {
        model(EnquiryModel::class)->delete($id);

        return redirect()->to('/admin/enquiries')->with('success', 'Enquiry deleted.');
    }
}
