<?php
class HomeController extends Controller {

    public function index() {

        $adventureModel = $this->model("Adventure");

        $data["mountains"] = $adventureModel->getMountains();
        $data["hills"] = $adventureModel->getHills();
        $data["beaches"] = $adventureModel->getBeaches();
        $data["waterfalls"] = $adventureModel->getWaterfalls();
        $data["gallery"] = $adventureModel->getGallery();

        $this->view("home", $data);
    }
}