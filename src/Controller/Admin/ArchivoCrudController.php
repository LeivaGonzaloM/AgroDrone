<?php

namespace App\Controller\Admin;

use App\Entity\Archivo;
use Doctrine\ORM\EntityManagerInterface;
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
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArchivoCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Archivo::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Archivo')->setEntityLabelInPlural('Archivos')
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
            ->add('nombre')
            ->add('tipo')
            ->add('fechaSubida')
            ->add('subidoPor')
            ->add('mision')
            ->add('dron');
    }
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('nombre', 'Nombre')->onlyOnIndex();
        yield ImageField::new('ruta', 'Archivo')
            ->setBasePath('/uploads')
            ->setUploadDir('public/uploads')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired($pageName === Crud::PAGE_NEW);
        yield TextField::new('tipo', 'Tipo')->hideOnForm();
        yield DateTimeField::new('fechaSubida', 'Fecha de subida')->hideOnForm();
        yield AssociationField::new('subidoPor', 'Subido por')->hideOnForm();
        yield AssociationField::new('mision', 'Mision');
        yield AssociationField::new('dron', 'Dron');
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof Archivo) {
            $entityInstance->setFechaSubida(new \DateTime());
            $entityInstance->setSubidoPor($this->getUser());
            $ruta = $entityInstance->getRuta() ?? '';
            $entityInstance->setNombre($ruta ?: 'archivo');
            $entityInstance->setTipo(pathinfo($ruta, PATHINFO_EXTENSION) ?: 'desconocido');
        }
        parent::persistEntity($entityManager, $entityInstance);
    }

    #[AdminRoute]
    public function exportPdf(EntityManagerInterface $entityManager): StreamedResponse
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERVISOR');
        $rows = $this->getRows($entityManager);
        $html = '<h1>Archivos</h1><table border="1" cellpadding="4"><tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Fecha</th><th>Subido por</th><th>Mision</th><th>Dron</th></tr>';
        foreach ($rows as $r) {
            $html .= '<tr>';
            foreach ($r as $v) {
                $html .= '<td>' . htmlspecialchars((string)$v) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        return new StreamedResponse(fn() => print($dompdf->output()), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="archivos.pdf"']);
    }

    #[AdminRoute]
    public function exportExcel(EntityManagerInterface $entityManager): StreamedResponse
    {
        $this->denyAccessUnlessGranted('ROLE_SUPERVISOR');
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(['ID', 'Nombre', 'Tipo', 'Fecha', 'Subido por', 'Mision', 'Dron'], null, 'A1');
        $sheet->fromArray($this->getRows($entityManager), null, 'A2');
        $writer = new Xlsx($spreadsheet);
        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Content-Disposition' => 'attachment; filename="archivos.xlsx"']);
    }

    /**
     * Obtiene todos los archivos y prepara sus datos en filas para exportarlos.
     *
     * @return array<int, array<int, mixed>> Filas con los datos de cada archivo.
     */
    private function getRows(EntityManagerInterface $entityManager): array
    {
        $rows = [];
        foreach ($entityManager->getRepository(Archivo::class)->findAll() as $i) {
            $rows[] = [$i->getId(), $i->getNombre(), $i->getTipo(), $i->getFechaSubida()?->format('Y-m-d H:i'), (string)$i->getSubidoPor(), (string)$i->getMision(), (string)$i->getDron()];
        }
        return $rows;
    }
}
