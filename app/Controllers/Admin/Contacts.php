<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contacts extends BaseController
{
    public function index()
    {
        return view('admin/contacts/index', [
            'title'    => 'Contact Messages',
            'contacts' => model(ContactModel::class)->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function status($id)
    {
        $status = $this->request->getPost('status');
        model(ContactModel::class)->update($id, ['status' => $status]);

        return redirect()->to('/admin/contacts')->with('success', 'Contact status updated.');
    }

    public function delete($id)
    {
        model(ContactModel::class)->delete($id);

        return redirect()->to('/admin/contacts')->with('success', 'Contact deleted.');
    }
}
