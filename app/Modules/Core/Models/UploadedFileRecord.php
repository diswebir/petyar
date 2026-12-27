<?php
namespace App\Modules\Core\Models;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class UploadedFileRecord extends Model
{
    use SoftDeletes;
    public const UPDATED_AT = null;
    protected $table = 'uploaded_files';
    protected $fillable = ['uuid','disk','relative_path','original_name','mime_type','extension','size_bytes','checksum_sha256','category','owner_type','owner_id','uploaded_by'];
    protected $casts = ['size_bytes' => 'integer', 'created_at' => 'datetime'];
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function ownerPet(): BelongsTo { return $this->belongsTo(Pet::class, 'owner_id'); }
    public function downloadUrl(): string { return route('files.download', $this); }
}
