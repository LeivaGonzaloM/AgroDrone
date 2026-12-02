<?php

namespace App\Controller\Admin;

use App\Entity\Mision;
use Dompdf\Dompdf;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Twig\Component\Option\ButtonVariant;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MisionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Mision::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Mision')->setEntityLabelInPlural('Misiones')
            ->setEntityPermission('ROLE_PILOTO');
    }

    public function configureActions(Actions $actions): Actions
    {
        $exportPdf = Action::new('exportPdf', 'Exportar PDF')->linkToCrudAction('exportPdf')->createAsGlobalAction()->setIcon('fa fa-file-pdf');
        $exportPdf->asDangerAction();
        $exportPdf->getAsDto()->setVariant(ButtonVariant::Outline);
        $exportExcel = Action::new('exportExcel', 'Exportar Excel')->linkToCrudAction('exportExcel')->createAsGlobalAction()->setIcon('fa fa-file-excel');
        $exportExcel->asSuccessAction();
        $exportExcel->getAsDto()->setVariant(ButtonVariant::Outline);

        $actions
            ->add(Crud::PAGE_INDEX, $exportPdf)
            ->add(Crud::PAGE_INDEX, $exportExcel)
            ->setPermission(Action::NEW, 'ROLE_USER')
            ->setPermission(Action::EDIT, 'ROLE_SUPERVISOR')
            ->setPermission(Action::DELETE, 'ROLE_ADMIN')
            ->setPermission('exportPdf', 'ROLE_SUPERVISOR')
            ->setPermission('exportExcel', 'ROLE_SUPERVISOR');

        if (!$this->isGranted('ROLE_SUPERVISOR') && !$this->isGranted('ROLE_ADMIN')) {
            $actions->disable(Action::EDIT);
        }
        if (!$this->isGranted('ROLE_ADMIN')) {
            $actions->disable(Action::DELETE);
        }

        return $actions;
    }



    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('fechaPlanificada')
            ->add('estado')
            ->add('parcela')
            ->add('dron')
            ->add('piloto')
            ->add('insumo');
    }
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield DateTimeField::new('fechaPlanificada', 'Fecha planificada');
        yield ChoiceField::new('estado', 'Estado')->setChoices(array_combine(Mision::ESTADOS, Mision::ESTADOS));
        yield TextareaField::new('observaciones', 'Observaciones')->hideOnIndex();
        yield AssociationField::new('parcela', 'Parcela');
        yield AssociationField::new('dron', 'Dron');
        yield AssociationField::new('piloto', 'Piloto');
        yield AssociationField::new('insumo', 'Insumo');
    }

    #[AdminRoute]
    public function exportPdf(): StreamedResponse
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERVISOR');
        $rows = $this->getRows();
        $html = '<h1>Misiones</h1><table border="1" cellpadding="4"><tr><th>ID</th><th>Fecha</th><th>Estado</th><th>Parcela</th><th>Dron</th><th>Piloto</th><th>Insumo</th></tr>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $value) {
                $html .= '<td>'.htmlspecialchars((string) $value).'</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        return new StreamedResponse(fn () => print($dompdf->output()), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="misiones.pdf"',
        ]);
    }

    #[AdminRoute]
    public function exportExcel(): StreamedResponse
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERVISOR');
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(['ID', 'Fecha', 'Estado', 'Parcela', 'Dron', 'Piloto', 'Insumo'], null, 'A1');
        $sheet->fromArray($this->getRows(), null, 'A2');
        $writer = new Xlsx($spreadsheet);
        return new StreamedResponse(function () use ($writer) { $writer->save('php://output'); }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="misiones.xlsx"',
        ]);
    }

    private function getRows(): array
    {
        $rows = [];
        foreach ($this->getContext()->getEntity()->getRepository()->findAll() as $item) {
            $rows[] = [$item->getId(), $item->getFechaPlanificada()?->format('Y-m-d H:i'), $item->getEstado(), (string) $item->getParcela(), (string) $item->getDron(), (string) $item->getPiloto(), (string) $item->getInsumo()];
        }
        return $rows;
    }
}
