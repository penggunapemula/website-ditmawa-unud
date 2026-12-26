<?php

namespace App\Support;

use App\Operator\Registry;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Trash
{
    /** @return Collection<int,array{key:string,type:string,title:string,id:int,deleted_at:Carbon}> */
    public static function all(): Collection
    {
        return collect(Registry::MAP)->keys()->flatMap(function (string $key) {
            $resource = Registry::get($key);
            if (! in_array(SoftDeletes::class, class_uses_recursive($resource->model), true)) {
                return [];
            }

            return $resource->model::onlyTrashed()->get()->map(fn ($m) => ['key' => $key, 'type' => $resource->label, 'title' => $resource->title($m), 'id' => $m->id, 'deleted_at' => $m->deleted_at]);
        })->sortByDesc('deleted_at')->values();
    }

    public static function purge(int $days): int
    {
        $old = self::all()->filter(fn ($row) => $row['deleted_at']->lt(now()->subDays($days)));
        $old->each(fn ($row) => Registry::get($row['key'])->model::onlyTrashed()->find($row['id'])?->forceDelete());

        return $old->count();
    }
}
