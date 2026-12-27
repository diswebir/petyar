<?php
namespace App\Modules\Core\Models;
use Illuminate\Database\Eloquent\Model;
class CodeSequence extends Model
{
    protected $table = 'code_sequences';
    protected $fillable = ['prefix','jalali_year','current_value'];
    protected $casts = ['jalali_year' => 'integer', 'current_value' => 'integer'];
}
