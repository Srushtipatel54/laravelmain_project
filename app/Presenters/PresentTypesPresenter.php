<?php

namespace App\Presenters;

use App\Transformers\PresentTypesTransformer;
use Prettus\Repository\Presenter\FractalPresenter;

/**
 * Class PresentTypesPresenter.
 *
 * @package namespace App\Presenters;
 */
class PresentTypesPresenter extends FractalPresenter
{
    /**
     * Transformer
     *
     * @return \League\Fractal\TransformerAbstract
     */
    public function getTransformer()
    {
        return new PresentTypesTransformer();
    }
}
