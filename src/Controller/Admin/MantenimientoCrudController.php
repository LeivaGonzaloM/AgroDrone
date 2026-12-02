<?php

namespace App\Controller\Admin;

use App\Entity\Mantenimiento;
use Dompdf\Dompdf;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Twig\Component\Option\ButtonVariant;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MantenimientoCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Mantenimiento::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Mantenimiento')->setEntityLabelInPlural('Mantenimientos')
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
        $actions->add(Crud::PAGE_INDEX, $exportPdf)->add(Crud::PAGE_INDEX, $exportExcel)
            ->setPermission(Action::NEW, 'ROLE_USER')->setPermission(Action::EDIT, 'ROLE_SUPERVISOR')
            ->setPermission(Action::DELETE, 'ROLE_ADMIN')->setPermission('exportPdf', 'ROLE_SUPERVISOR')->setPermission('exportExcel', 'ROLE_SUPERVISOR');
        if (!$this->isGranted('ROLE_SUPERVISOR') && !$this->isGranted('ROLE_ADMIN')) { $actions->disable(Action::EDIT); }
        if (!$this->isGranted('ROLE_ADMIN')) { $actions->disable(Action::DELETE); }
        return $actions;
    }



    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('fecha')
            ->add('descripcion')
            ->add('costo')
            ->add('dron')
            ->add('tecnico');
    }
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield DateTimeField::new('fecha', 'Fecha');
        yield TextareaField::new('descripcion', 'Descripcion');
        yield NumberField::new('costo', 'Costo');
        yield AssociationField::new('dron', 'Dron');
        yield AssociationField::new('tecnico', 'Tecnico');
    }

    #[AdminRoute]
    public function exportPdf(): StreamedResponse
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERVISOR');
        $rows = $this->getRows();
        $html = '<h1>Mantenimientos</h1><table border="1" cellpadding="4"><tr><th>ID</th><th>Fecha</th><th>Descripcion</th><th>Costo</th><th>Dron</th><th>Tecnico</th></tr>';
        foreach ($rows as $r) { $html .= '<tr>'; foreach ($r as $v) { $html .= '<td>'.htmlspecialchars((string)$v).'</td>'; } $html .= '</tr>'; }
        $html .= '</table>';
        $dompdf = new Dompdf(); $dompdf->loadHtml($html); $dompdf->render();
        return new StreamedResponse(fn () => print($dompdf->output()), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="mantenimientos.pdf"']);
    }

    #[AdminRoute]
    public function exportExcel(): StreamedResponse
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERVISOR');
        $spreadsheet = new Spreadsheet(); $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(['ID','Fecha','Descripcion','Costo','Dron','Tecnico'], null, 'A1');
        $sheet->fromArray($this->getRows(), null, 'A2');
        $writer = new Xlsx($spreadsheet);
        return new StreamedResponse(function () use ($writer) { $writer->save('php://output'); }, 200, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Content-Disposition' => 'attachment; filename="mantenimientos.xlsx"']);
    }

    private function getRows(): array
    {
        $rows = [];
        foreach ($this->getContext()->getEntity()->getRepository()->findAll() as $i) {
            $rows[] = [$i->getId(), $i->getFecha()?->format('Y-m-d H:i'), $i->getDescripcion(), $i->getCosto(), (string)$i->getDron(), (string)$i->getTecnico()];
        }
        return $rows;
    }
}
