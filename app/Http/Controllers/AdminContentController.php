<?php
namespace App\Http\Controllers;

use App\Traits\HandlesAdminCrud;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    use HandlesAdminCrud;

    // You can define specific validation rules per model here:
    protected function validateProgram(Request $request) {
        return $request->validate(['title' => 'required', 'description' => 'required']);
    }

    protected function validateMentor(Request $request) {
        return $request->validate(['name' => 'required', 'bio' => 'required']);
    }

    // The trait maps routes to these generic methods:
    public function index()   { return $this->_index(); }
    public function create()  { return $this->_form(); }
    public function edit($id) { return $this->_form($id); }
    public function store(Request $r) { return $this->_save($r); }
    public function update(Request $r, $id) { return $this->_save($r, $id); }
    public function destroy($id) { return $this->_destroy($id); }
}