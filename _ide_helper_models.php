<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $thumbnail
 * @property string|null $excerpt
 * @property string $content
 * @property string $status
 * @property int|null $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Article newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Article newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Article query()
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereExcerpt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereThumbnail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Article whereUserId($value)
 */
	class Article extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $kategori
 * @property string $nama
 * @property string $jumlah
 * @property string $satuan
 * @property string $harga
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku query()
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BahanBaku whereUpdatedAt($value)
 */
	class BahanBaku extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string $no_hp
 * @property string $alamat
 * @property string|null $email
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pesanan> $pesanans
 * @property-read int|null $pesanans_count
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelanggan whereUpdatedAt($value)
 */
	class Pelanggan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $pelanggan_id
 * @property int $produk_id
 * @property string $alamat
 * @property string $jumlah
 * @property string $harga
 * @property string $total
 * @property string $dp
 * @property string $pelunasan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $tanggal_pesan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Pelanggan $pelanggan
 * @property-read \App\Models\Produk $produk
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereDp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan wherePelangganId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan wherePelunasan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereProdukId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereTanggalPesan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pesanan whereUpdatedAt($value)
 */
	class Pesanan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string|null $motif
 * @property string|null $ukuran
 * @property string|null $warna
 * @property string $harga
 * @property string $stok
 * @property string|null $foto
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pesanan> $pesanans
 * @property-read int|null $pesanans_count
 * @method static \Illuminate\Database\Eloquent\Builder|Produk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Produk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Produk query()
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereMotif($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereStok($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereUkuran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Produk whereWarna($value)
 */
	class Produk extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutRole($roles, $guard = null)
 */
	class User extends \Eloquent {}
}

