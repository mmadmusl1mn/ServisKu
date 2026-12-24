<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

/**
 * Base view class for every ServisKu page.
 */
class AppView extends View
{
    /**
     * Give the page numbers the HTML classes that Bootstrap expects.
     *
     * @return void
     */
    public function initialize(): void
    {
        $this->loadHelper('Paginator', ['templates' => [
            'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
            'current' => '<li class="page-item active"><a class="page-link" href="{{url}}">{{text}}</a></li>',
            'nextActive' => '<li class="page-item"><a class="page-link" rel="next" href="{{url}}">{{text}}</a></li>',
            'nextDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
            'prevActive' => '<li class="page-item"><a class="page-link" rel="prev" href="{{url}}">{{text}}</a></li>',
            'prevDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
        ]]);
    }
}
