<?php

namespace App\Exports;

use App\Models\AppUser;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AppUsersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return AppUser::with(['mandal', 'district', 'state', 'country', 'profession', 'crop'])
            ->get()
            ->map(function ($user) {
                return [
                    'ID'            => $user->id,
                    'Name'          => $user->name,
                    'Profile Image' => $user->profile_image ? asset($user->profile_image) : '',
                    'Mobile'        => $user->country_code . $user->number,
                    'Mandal'        => $user->mandal->name ?? '',
                    'District'      => $user->district->name ?? '',
                    'State'         => $user->state->name ?? '',
                    'Country'       => $user->country->name ?? '',
                    'Profession'    => $user->profession->name ?? '',
                    'Verified'      => $user->is_verified ? 'Yes' : 'No',
                    'Device Type'   => $user->device_type,
                    'Status'        => $user->status,
                    'Form Name'     => $user->form_name,
                    'Farm Quantity' => $user->farm_quantity,
                    'Size Unit'     => $user->size_unit,
                    'Crops'         => $user->crop->pluck('name')->implode(', ') ?? '',
                    'Created At'    => $user->created_at,
                    'Updated At'    => $user->updated_at,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID','Name','Profile Image','Mobile','Mandal','District','State','Country','Profession',
            'Verified','Device Type','Status','Form Name','Farm Quantity','Size Unit','Crops',
            'Created At','Updated At'
        ];
    }
}
