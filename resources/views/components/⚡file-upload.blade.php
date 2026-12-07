<?php

use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Employee;
use App\Models\xmlFile;
use App\checktype;
use Carbon\Carbon;

new class extends Component {
    use WithFileUploads;

    #[Validate('required|file|mimes:xml|max:2048')]
    public $upload_xml = null;

    public ?string $successMessage = null;
    public ?string $errorMessage = null;

    public function save()
    {
        $this->validate();
        $this->successMessage = null;
        $this->errorMessage = null;

        $xml = simplexml_load_file($this->upload_xml->getRealPath());

        if (!$xml) {
            $this->errorMessage = 'File not correct';
            return;
        }

        $rows = $xml->xpath('//ROW') ?: [];

        $errors_in_date = 0;
        $added = 0;
        $duplicated = 0;

        foreach ($rows as $row) {
            $attrs = $row->attributes();

            $type = checktype::check_type_clean((string) ($attrs['checktype'] ?? ''));

            $pin = trim((string) ($attrs['Pin'] ?? ''));
            if ($pin === '') {
                continue;
            }

            Employee::firstOrCreate(
                ['pin' => $pin],
                ['salary' => fake()->randomFloat(2, 3000, 15000)]
            );

            try {
                $rowData = trim((string) ($attrs['sDate'] ?? ''));
                $sDate = $rowData ? Carbon::createFromFormat('d/m/Y', $rowData)->format('Y-m-d') : null;
            } catch (\Exception $e) {
                $errors_in_date++;
                continue;
            }

            $rowTime = trim((string) ($attrs['sTime'] ?? ''));
            $sTime = $rowTime ? Carbon::parse($rowTime)->format('H:i:s') : null;

            $punch = xmlFile::firstOrCreate(
                [
                    'pin'    => $pin,
                    's_time' => $sTime,
                    's_date' => $sDate,
                ],
                [
                    'machine_name' => trim((string) ($attrs['MachineName'] ?? '')),
                    'check_type'   => $type ? $type->value : strtoupper(trim((string) ($attrs['checktype'] ?? ''))),
                    'sensor_id'    => trim((string) ($attrs['sensorid'] ?? '')),
                ]
            );

            if ($punch->wasRecentlyCreated) {
                $added++;
            } else {
                $duplicated++;
            }
        }

        if ($added === 0 && $duplicated > 0) {
            $this->errorMessage = 'This file was already uploaded.';
            $this->upload_xml = null;
            return;
        }

        $this->successMessage = "File Uploaded and saved Succsesfully, Added : $added | Any Duplicataes? : $duplicated | Number of wrong dates : $errors_in_date";
        $this->upload_xml = null;
    }
};
?>

<div>
    <div class="card shadow">
        <div class="card-header bg-white text-center fw-bold fs-5 py-3">
            Upload Attendance File
        </div>

        <div class="card-body p-4">
            @if($successMessage)
                <div class="alert alert-success">{{ $successMessage }}</div>
            @endif

            @if($errorMessage)
                <div class="alert alert-danger">{{ $errorMessage }}</div>
            @endif

            @error('upload_xml')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <form wire:submit="save">
                <div class="mb-3">
                    <input type="file" wire:model="upload_xml" class="form-control" accept=".xml">
                </div>

                
                <div wire:loading wire:target="upload_xml" class="mb-3 w-100"
                    x-data="{ progress: 0 }"
                    x-on:livewire-upload-start.window="progress = 0"
                    x-on:livewire-upload-progress.window="progress = $event.detail.progress"
                    x-on:livewire-upload-finish.window="progress = 100">
                    <div class="progress rounded-3 " style="height: 28px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated fw-bold fs-6" role="progressbar" :style="'width: ' + progress + '%'" x-text="progress + '%'"></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="upload_xml,save">
                    <span wire:loading.remove wire:target="upload_xml,save">Upload File</span>
                    <span wire:loading wire:target="upload_xml,save">
                        <span class="spinner-border spinner-border-sm"></span> Loading...
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>