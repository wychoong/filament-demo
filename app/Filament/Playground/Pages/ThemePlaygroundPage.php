<?php

namespace App\Filament\Playground\Pages;

use App\Enums\LeaveStatus;
use App\Enums\LeaveType;
use App\Filament\Playground\Components\TokenCustomizer;
use App\Filament\Resources\HR\Employees\Schemas\EmployeeForm;
use App\Models\HR\Employee;
use App\Models\HR\LeaveRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Inertia\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;
use Filament\Support\Enums\VerticalAlignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

/**
 * The theme playground: an employee's edit form (the demo's `EmployeeForm`, with its tabs) and their leave requests
 * below it, next to the token customizer, which re-themes the page as its settings change. Registered in both
 * playground panels, so the same class is served by the React and the Vue front end.
 *
 * @property-read Schema $form
 */
class ThemePlaygroundPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'theme';

    protected static ?string $navigationLabel = 'Theme playground';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?int $navigationSort = -1;

    public ?int $employeeId = null;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function getTitle(): string | Htmlable
    {
        return $this->getEmployee()->name ?? 'Theme playground';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Change the theme in the panel on the right: the page follows as you pick, and the PHP for your panel is at its bottom.';
    }

    public function mount(): void
    {
        $this->employeeId = Employee::query()->orderBy('id')->value('id');

        $this->form->fill($this->getEmployee()?->attributesToArray() ?? []);
    }

    public function getEmployee(): ?Employee
    {
        return once(fn (): ?Employee => Employee::query()->whereKey($this->employeeId ?? Employee::query()->orderBy('id')->value('id'))->first());
    }

    public function form(Schema $schema): Schema
    {
        return EmployeeForm::configure($schema)
            ->model($this->getEmployee() ?? Employee::class)
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Group::make([
                        Form::make([EmbeddedSchema::make('form')])
                            ->id('form')
                            ->livewireSubmitHandler('save')
                            ->footer([
                                Actions::make([
                                    Action::make('save')
                                        ->label('Save changes')
                                        ->submit('save'),
                                ]),
                            ]),
                        EmbeddedTable::make(),
                    ]),
                    TokenCustomizer::make()
                        ->grow(false),
                ])
                    ->from('lg')
                    ->verticalAlignment(VerticalAlignment::Start),
            ]);
    }

    public function save(): void
    {
        $employee = $this->getEmployee();

        if (! $employee) {
            return;
        }

        $employee->update($this->form->getState());

        Notification::make()
            ->title('Saved')
            ->success()
            ->send();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Leave requests')
            ->description('The employee\'s leave requests, as the relation manager below the edit form shows them.')
            ->query(fn (): Builder => LeaveRequest::query()->where('employee_id', $this->getEmployee()?->getKey()))
            ->defaultSort('start_date', 'desc')
            ->columns([
                TextColumn::make('type')
                    ->badge()
                    ->sortable(),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('days_requested')
                    ->label('Days')
                    ->numeric(decimalPlaces: 1)
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('reason')
                    ->limit(40)
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(LeaveStatus::class),
                SelectFilter::make('type')
                    ->options(LeaveType::class),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
