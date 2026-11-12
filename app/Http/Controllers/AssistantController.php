<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssistantController extends Controller
{
    protected $viewPath = "assistant/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function assistantPanel(Request $request) {
        $assistant = $request->user("assistant");

        return $this->renderView("assistantPanel", ["orders" => $assistant->orders]);
    }
}
