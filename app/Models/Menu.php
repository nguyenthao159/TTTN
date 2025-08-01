<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'menu';

    protected $fillable = [
        'name',
        'link',
        'table_id',
        'type',
        'parent_id',
        'sort_order',
        'position',
        'level',
        'created_by',
        'updated_by',
        'status'
    ];

    protected $casts = [
        'table_id' => 'integer',
        'parent_id' => 'integer',
        'sort_order' => 'integer',
        'level' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getMenusByPosition($position)
    {
        return self::where('position', $position)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get();
    }

    public static function getMenuTree($position = null)
    {
        $query = self::where('status', 1)
            ->orderBy('sort_order');

        if ($position) {
            $query->where('position', $position);
        }

        $menus = $query->get();
        return self::buildTree($menus);
    }

    private static function buildTree($menus, $parentId = 0)
    {
        $branch = [];
        foreach ($menus as $menu) {
            if ($menu->parent_id == $parentId) {
                $children = self::buildTree($menus, $menu->id);
                if ($children) {
                    $menu->children = $children;
                }
                $branch[] = $menu;
            }
        }
        return $branch;
    }

    public static function getMainMenu()
    {
        return self::where('position', 'mainmenu')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get();
    }

    public static function getFooterMenu()
    {
        return self::where('position', 'footermenu')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get();
    }
}
