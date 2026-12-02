<?php

namespace App\Controller\Admin;

use App\Entity\Dron;
use Dompdf\Dompdf;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Twig\Component\Option\ButtonVariant;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class DronCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Dron::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Dron')
            ->setEntityLabelInPlural('Drones')
            ->setEntityPermission('ROLE_ADMIN');
    }

    public function configureActions(Actions $actions): Actions
    {
        $exportPdf = Action::new('exportPdf', 'Exportar PDF')->linkToCrudAction('exportPdf')->createAsGlobalAction()->setIcon('fa fa-file-pdf');
        $exportPdf->asDangerAction();
        $exportPdf->getAsDto()->setVariant(ButtonVariant::Outline);
        $exportExcel = Action::new('exportExcel', 'Exportar Excel')->linkToCrudAction('exportExcel')->createAsGlobalAction()->setIcon('fa fa-file-excel');
        $exportExcel->asSuccessAction();
        $exportExcel->getAsDto()->setVariant(ButtonVariant::Outline);

        return $actions
            ->add(Crud::PAGE_INDEX, $exportPdf)
            ->add(Crud::PAGE_INDEX, $exportExcel)
            ->setPermission('exportPdf', 'ROLE_ADMIN')
            ->setPermission('exportExcel', 'ROLE_ADMIN');
    }



    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('matricula')
            ->add('modelo')
            ->add('estado')
            ->add('capacidadCarga');
    }
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('matricula', 'Matricula');
        yield TextField::new('modelo', 'Modelo');
        yield ChoiceField::new('estado', 'Estado')->setChoices(array_combine(Dron::ESTADOS, Dron::ESTADOS));
        yield NumberField::new('capacidadCarga', 'Capacidad de carga');
    }
}
