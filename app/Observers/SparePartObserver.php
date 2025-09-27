<?php
namespace App\Observers;

use App\Models\SparePart;

class SparePartObserver
{
    public function created(SparePart $sparpart)
    {
        $category = $sparpart->category;

        if ($category && $category->active == 0) {
            $category->update(['active' => 1]);
        }
    }

    public function deleted(SparePart $sparpart)
    {
        $category = $sparpart->category;

        if ($category && $category->spareParts()->count() === 0) {
            $category->update(['active' => 0]);
        }
    }
}