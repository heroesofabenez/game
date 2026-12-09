<?php
declare(strict_types=1);

namespace HeroesofAbenez\Presenters;

use HeroesofAbenez\Model\Location;

/**
 * Presenter Map
 *
 * @author Jakub Konečný
 */
final class MapPresenter extends BasePresenter
{
    public function __construct(private readonly Location $locationModel)
    {
        parent::__construct();
    }

    public function actionLocal(): void
    {
        $this->locationModel->user = $this->user;
        $stages = $this->locationModel->accessibleStages();
        $currentStage = $stages[$this->user->identity->stage];
        $this->template->points = $stages;
        $this->template->routes = $this->locationModel->stageRoutes($currentStage->area);
    }

    public function actionGlobal(): void
    {
        $this->template->points = $this->locationModel->accessibleAreas();
        $this->template->routes = $this->locationModel->areaRoutes();
        $this->template->currentStage = $this->locationModel->getStage($this->user->identity->stage);
    }
}
