<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\User;

use Illuminate\Support\Facades\DB;

class ModerController extends Controller
{
    protected $viewPath = "moder/";

    protected function renderView($view, $data = []) {
        return view($this->viewPath . $view, $data);
    }

    public function moderPanel(Request $request) {
        $moder = $request->user("moder");

        $reports = Report::all();

        return $this->renderView("moderPanel", ["moder" => $moder, "reports" => $reports]);
    }

    public function reportAccept(Request $request) {
        $moder = $request->user("moder");
        $id = $request->input("id");

        $report = Report::find($id);

        if (!$report)
            return redirect()->route("moderPanel")->withErrors(["Жалоба не существует"]);

        if ($report->status !== "waiting")
            return redirect()->route("moderPanel")->withErrors(["Вы не можете принять эту жалобу"]);

        $report->update(["status" => "accepted", "moder_id" => $moder->id]);

        $sessions = DB::table('sessions')->where(['user_id' => $report->to_id, 'guard' => 'web']);

        if ($sessions->exists()) {
            $sessions->delete();
        }

        return redirect()->route("moderPanel");
    }

    public function reportDeny(Request $request) {
        $moder = $request->user("moder");
        $id = $request->input("id");
        
        $report = Report::find($id);

        if (!$report)
            return redirect()->route("moderPanel")->withErrors(["Жалоба не существует"]);

        if ($report->status !== "waiting")
            return redirect()->route("moderPanel")->withErrors(["Вы не можете отклонить эту жалобу"]);

        $report->update(["status" => "denied", "moder_id" => $moder->id]);

        return redirect()->route("moderPanel");
    }

    public function rejectDecision(Request $request) {
        $moder = $request->user("moder");
        $id = $request->input("id");

        $report = Report::find($id);

        if (!$report)
            return redirect()->route("moderPanel")->withErrors(["Жалоба не существует"]);

        if ($report->status === "waiting")
            return redirect()->route("moderPanel")->withErrors(["Вы не можете отменить решение по этой жалобе"]);

        $report->update(["status" => "waiting", "moder_id" => null]);

        return redirect()->route("moderPanel");
    }

    public function checkProfile() {
        $id = request()->input("id");

        $user = User::find($id);

        return $this->renderView("checkProfile", ["user" => $user]);
    }
}
