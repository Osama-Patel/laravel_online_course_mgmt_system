<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CourseCard extends Component
{
    public $title;
    public $teachername;
    public $description;
    /**
     * Create a new component instance.
     */
    public function __construct($title='',$teachername='',$description='')
    {
        $this->title=$title;
        $this->teachername=$teachername;
        $this->description=$description;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.course-card');
    }
}
