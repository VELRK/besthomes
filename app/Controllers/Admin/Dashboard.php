<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\ContactModel;
use App\Models\EnquiryModel;
use App\Models\ProjectModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title'            => 'Dashboard',
            'projectsCount'    => model(ProjectModel::class)->countAllResults(),
            'enquiriesCount'   => model(EnquiryModel::class)->countAllResults(),
            'contactsCount'    => model(ContactModel::class)->countAllResults(),
            'blogsCount'       => model(BlogModel::class)->countAllResults(),
            'newEnquiries'     => model(EnquiryModel::class)->where('status', 'New')->orderBy('id', 'DESC')->findAll(5),
            'unreadContacts'   => model(ContactModel::class)->where('status', 'Unread')->orderBy('id', 'DESC')->findAll(5),
        ];

        return view('admin/dashboard', $data);
    }
}
