<?php

namespace App\Filament\Resources\InformasiLowonganResource\Pages;

use App\Filament\Resources\InformasiLowonganResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class EditInformasiLowongan extends EditRecord
{
    protected static string $resource = InformasiLowonganResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getSavedNotificationTitle(): ?string
    {
        return 'Informasi lowongan berhasil diperbarui';
    }
    
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Store the original data for comparison later
        $this->originalData = $data;
        
        // Check if the current user is an admin/super_admin and the record belongs to HRD
        $isAdmin = Auth::user()->hasRole('admin') || Auth::user()->hasRole('super_admin');
        $record = $this->getRecord();
        // Check if this is an HRD submission (has hrd_id)
        $isHrdLowongan = !empty($record->hrd_id);
        
        if ($isAdmin && $isHrdLowongan) {
            // Admin can only update status and keterangan fields for HRD lowongan
            // We'll handle this in the form() method by making other fields disabled
        }
        
        // We'll show notifications in the mount method to avoid duplicates
        return $data;
    }
    
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Check if the current user is an admin/super_admin and the record belongs to HRD
        $isAdmin = Auth::user()->hasRole('admin') || Auth::user()->hasRole('super_admin');
        // Check if this is an HRD submission (has hrd_id)
        $isHrdLowongan = !empty($record->hrd_id);
        
        if ($isAdmin && $isHrdLowongan) {
            // Admin can only update status and keterangan fields for HRD lowongan
            $allowedFields = ['status', 'keterangan'];
            $filteredData = [];
            
            // Extract only the allowed fields from the data array
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $filteredData[$field] = $data[$field];
                }
            }
            
            // Update only the allowed fields
            $record->update($filteredData);
            
            // Show notification about restricted edit
            Notification::make()
                ->title('Perubahan Berhasil')
                ->body('Status dan keterangan lowongan berhasil diperbarui.')
                ->success()
                ->send();
                
            return $record->fresh();
        }
        
        // For non-admin users or admin editing their own lowongan, proceed normally
        return parent::handleRecordUpdate($record, $data);
    }
    

    
    public function mount($record): void
    {
        parent::mount($record);
        
        // Check if the current user is an admin/super_admin and the record belongs to HRD
        $record = $this->getRecord();
        $isAdmin = Auth::user()->hasRole('admin') || Auth::user()->hasRole('super_admin');
        // Check if this is an HRD submission (has hrd_id)
        $isHrdLowongan = !empty($record->hrd_id);
        
        if ($isAdmin && $isHrdLowongan) {
            // Add a notification about restricted editing
            Notification::make()
                ->title('Perhatian: Mode Edit Terbatas')
                ->body('Sebagai admin, Anda hanya dapat mengubah status dan keterangan untuk lowongan yang dibuat oleh HRD.')
                ->warning()
                ->persistent()
                ->send();
                
            // Disable all fields except status and keterangan
            $this->disableFormFieldsExcept(['status', 'keterangan']);
        }
    }
    
    /**
     * Disable all form fields except the specified ones
     */
    protected function disableFormFieldsExcept(array $allowedFields): void
    {
        $components = $this->form->getComponents();
        
        foreach ($components as $component) {
            $this->processComponent($component, $allowedFields);
        }
    }
    
    /**
     * Process a component and its children recursively
     */
    protected function processComponent($component, array $allowedFields): void
    {
        // If component has children, process them
        if (method_exists($component, 'getChildComponents')) {
            $childComponents = $component->getChildComponents();
            
            if (is_array($childComponents)) {
                foreach ($childComponents as $child) {
                    $this->processComponent($child, $allowedFields);
                }
            }
        }
        
        // If this is a field with a name, check if it should be disabled
        if (method_exists($component, 'getName')) {
            $fieldName = $component->getName();
            
            if (!in_array($fieldName, $allowedFields) && method_exists($component, 'disabled')) {
                $component->disabled();
            }
        }
    }
}
