<?php

namespace App\Livewire;

use App\Models\License;
use App\Models\Team;
use Flux;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TeamLicenses extends Component
{
    use WithPagination, WithFileUploads;

    public $team;
    public $licenseId;
    public $name;
    public $type;
    public $license_key;
    public $renewal_length;
    public $next_renewal;
    public $description;
    public $file;
    public $renewal_cost;
    public $price;
    public $sites_allowed;

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->licenses = License::where('team_id', $team->id)->paginate(20);
    }

    public function addLicense()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'license_key' => 'required|string',
            'renewal_length' => 'nullable|integer',
            'next_renewal' => 'nullable|date',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // Max file size 10MB
            'renewal_cost' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'sites_allowed' => 'nullable|integer',
        ]);

        $filePath = $this->file ? $this->file->store('licenses', 's3') : null;
        
        $companyOwned = $this->team->id == 1 ? true : false;

        if (!$companyOwned) {
            $this->renewal_cost = $this->price;
        }

        License::create([
            'team_id' => $this->team->id,
            'name' => $this->name,
            'type' => $this->type,
            'license_key' => $this->license_key,
            'renewal_length' => $this->renewal_length,
            'next_renewal' => $this->next_renewal,
            'description' => $this->description,
            'file' => $filePath,
            'renewal_cost' => $this->renewal_cost * 100,
            'price' => $this->price * 100,
            'sites_allowed' => $this->sites_allowed,
            'company_owned' => $companyOwned,

        ]);

        $this->dispatch('license-saved', name: $this->name);

        Flux::toast(text: 'Your license has been saved.', variant: 'success');

        $this->resetForm();
        $this->licenses = License::where('team_id', $this->team->id)->paginate(20);
    }

    public function editLicense($id)
    {
        $license = License::findOrFail($id);
        $this->licenseId = $license->id;
        $this->name = $license->name;
        $this->type = $license->type;
        $this->license_key = $license->decrypted_license_key;
        $this->renewal_length = $license->renewal_length;
        $this->next_renewal = $license->next_renewal;
        $this->description = $license->description;
        $this->renewal_cost = $license->renewal_cost;
        $this->price = $license->price;
        $this->sites_allowed = $license->sites_allowed;
    }

    public function updateLicense()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'license_key' => 'required|string',
            'renewal_length' => 'nullable|integer',
            'next_renewal' => 'nullable|date',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // Max file size 10MB
            'renewal_cost' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'sites_allowed' => 'nullable|integer',
        ]);

        $license = License::findOrFail($this->licenseId);

        // If a new file is uploaded, delete the old one
        if ($this->file) {
            if ($license->file) {
                Storage::disk('s3')->delete($license->file);
            }
            $filePath = $this->file->store('licenses', 's3');
        } else {
            $filePath = $license->file;
        }

        $filePath = $this->file ? $this->file->store('licenses', 's3') : $license->file;

        $license->update([
            'name' => $this->name,
            'type' => $this->type,
            'license_key' => $this->license_key,
            'renewal_length' => $this->renewal_length,
            'next_renewal' => $this->next_renewal,
            'description' => $this->description,
            'file' => $filePath,
            'renewal_cost' => $this->renewal_cost,
            'price' => $this->price,
            'sites_allowed' => $this->sites_allowed,
        ]);

        session()->flash('message', 'Plugin updated successfully.');

        Flux::toast(text: 'Your license has been updated successfully.', variant: 'success');

        $this->resetForm();
        $this->licenses = License::where('team_id', $this->team->id)->paginate(20);
    }

    public function deleteLicense($id)
    {
        $license = License::findOrFail($id);

        if ($license->file) {
            Storage::disk('s3')->delete($license->file);
        }

        $license->delete();

        session()->flash('message', 'Plugin deleted successfully.');

        Flux::toast(text: 'Your license has been deleted successfully.', variant: 'success');

        $this->resetForm();
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->licenseId = null;
        $this->name = '';
        $this->type = '';
        $this->license_key = '';
        $this->renewal_length = '';
        $this->next_renewal = '';
        $this->description = '';
        $this->file = null;
        $this->renewal_cost = '';
        $this->price = '';
        $this->sites_allowed = '';
    }

    public function render()
    {
        $licenses = License::where('team_id', $this->team->id)->paginate(20);
        return view('livewire.team-licenses', compact('licenses'));
    }
}
