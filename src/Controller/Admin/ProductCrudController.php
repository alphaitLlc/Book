<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Controller\Admin\CategoryCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\{
    Action,
    Actions,
    Crud,
    Filters,
    KeyValueStore
};
use EasyCorp\Bundle\EasyAdminBundle\Field\{
    IdField,
    TextField,
    MoneyField,
    TextEditorField,
    UrlField,
    ImageField,
    AssociationField
};
use EasyCorp\Bundle\EasyAdminBundle\Filter\{
    EntityFilter,
    TextFilter,
    NumericFilter
};

class ProductCrudController extends AbstractCrudController
{
    private const IMAGE_UPLOAD_DIR = 'public/uploads/images';
    private const IMAGE_BASE_PATH = 'uploads/images';
    private const MAX_STRING_LENGTH = 255;
    private const TEXT_EDITOR_ROWS = 10;

    public static function getEntityFqcn(): string
    {
        return Product::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Product')
            ->setEntityLabelInPlural('Products')
            ->setSearchFields(['title', 'subtitle', 'description'])
            ->setDefaultSort(['id' => 'DESC'])
            ->setPageTitle('index', '%entity_label_plural% - Administration')
            ->setPaginatorPageSize(20);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->update(Crud::PAGE_INDEX, Action::NEW, function (Action $action) {
                return $action
                    ->setIcon('fa fa-plus')
                    ->setLabel('Add Product');
            })
            ->addBatchAction(Action::new('export', 'Export')
                ->linkToCrudAction('export')
                ->addCssClass('btn btn-primary')
                ->setIcon('fa fa-download'));
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('category'))
            ->add(TextFilter::new('title'))
            ->add(NumericFilter::new('price'))
            ->add(EntityFilter::new('user', 'Author'));
    }

    public function configureFields(string $pageName): iterable
    {
        $fields = [
            IdField::new('id')
                ->hideOnForm()
                ->hideOnIndex(),
        ];

        return array_merge(
            $fields,
            $this->getBasicInfoFields(),
            $this->getMediaFields($pageName),
            $this->getRelationFields()
        );
    }

    private function getBasicInfoFields(): array
    {
        return [
            TextField::new('title')
                ->setMaxLength(self::MAX_STRING_LENGTH)
                ->setRequired(true)
                ->setHelp('The main title of the product')
                ->setColumns(6),

            TextField::new('subtitle')
                ->setMaxLength(self::MAX_STRING_LENGTH)
                ->setRequired(false)
                ->setHelp('A brief subtitle or tagline')
                ->setColumns(6),

            TextEditorField::new('description')
                ->setNumOfRows(self::TEXT_EDITOR_ROWS)
                ->setRequired(false)
                ->setHelp('Detailed product description')
                ->setColumns(12),

            MoneyField::new('price')
                ->setCurrency('USD')
                ->setStoredAsCents(false)
                ->setRequired(true)
                ->setHelp('Product price in USD')
                ->setColumns(6),

            TextField::new('slug')
                ->setMaxLength(self::MAX_STRING_LENGTH)
                ->setRequired(false)
                ->setHelp('URL-friendly version of the title (auto-generated if empty)')
                ->setColumns(6),
        ];
    }

    private function getMediaFields(string $pageName): array
    {
        $imageField = ImageField::new('image')
            ->setBasePath(self::IMAGE_BASE_PATH)
            ->setUploadDir(self::IMAGE_UPLOAD_DIR)
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired($pageName === Crud::PAGE_NEW)
            ->setHelp('Product main image (max 2MB)')
            ->setColumns(6);

        if ($pageName === Crud::PAGE_EDIT) {
            $imageField->setRequired(false);
        }

        return [
            $imageField,

            UrlField::new('video')
                ->setRequired(false)
                ->setHelp('YouTube or Vimeo video URL')
                ->setColumns(6),

            UrlField::new('link')
                ->setRequired(false)
                ->setHelp('Link to external product page')
                ->setColumns(6),
        ];
    }

    private function getRelationFields(): array
    {
        return [
            AssociationField::new('category')
                ->setRequired(true)
                ->setCrudController(CategoryCrudController::class)
                ->setHelp('Select a category for this product')
                ->setColumns(6),

            AssociationField::new('user', 'Author')
                ->setRequired(true)
                ->setHelp('Select the author of this product')
                ->setColumns(6),
        ];
    }
}