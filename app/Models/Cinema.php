<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;


class Cinema extends Model
{
    //mengaktifkan softdeletest:menghapus tanpa benar2 hilanhg di db
    use SoftDeletes;
    //mendaftarkan clum2 selain yg bawan nya lain d dan times
    protected $fillable = ['name', 'location'];

    public function schedules()
    {
        return $this->hasMany(schedules::calass);
    }
}
