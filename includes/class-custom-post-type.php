<?php
/**
 * Registro do Custom Post Type e Taxonomias
 *
 * @package Hapvida_Banco_Antidoorway
 */

class HBD_Custom_Post_Type {

    /**
     * Construtor
     */
    public function __construct() {
        add_action('init', [$this, 'register_post_type']);
        add_action('init', [$this, 'register_taxonomies']);
    }

    /**
     * Registrar Custom Post Type: banco_cidade
     */
    public function register_post_type() {
        $labels = [
            'name'                  => 'Banco de Cidades',
            'singular_name'         => 'Cidade',
            'menu_name'             => 'Banco de Cidades',
            'name_admin_bar'        => 'Cidade',
            'archives'              => 'Arquivo de Cidades',
            'attributes'            => 'Atributos da Cidade',
            'parent_item_colon'     => 'Cidade Pai:',
            'all_items'             => 'Todas as Cidades',
            'add_new_item'          => 'Adicionar Nova Cidade',
            'add_new'               => 'Adicionar Nova',
            'new_item'              => 'Nova Cidade',
            'edit_item'             => 'Editar Cidade',
            'update_item'           => 'Atualizar Cidade',
            'view_item'             => 'Ver Cidade',
            'view_items'            => 'Ver Cidades',
            'search_items'          => 'Buscar Cidades',
            'not_found'             => 'Nenhuma cidade encontrada',
            'not_found_in_trash'    => 'Nenhuma cidade encontrada na lixeira',
            'featured_image'        => 'Imagem Destacada',
            'set_featured_image'    => 'Definir imagem destacada',
            'remove_featured_image' => 'Remover imagem destacada',
            'use_featured_image'    => 'Usar como imagem destacada',
            'insert_into_item'      => 'Inserir na cidade',
            'uploaded_to_this_item' => 'Enviado para esta cidade',
            'items_list'            => 'Lista de cidades',
            'items_list_navigation' => 'Navegação da lista de cidades',
            'filter_items_list'     => 'Filtrar lista de cidades',
        ];

        $args = [
            'label'                 => 'Banco de Cidades',
            'description'           => 'Banco de dados de cidades com informações Hapvida',
            'labels'                => $labels,
            'supports'              => ['title', 'revisions'],
            'taxonomies'            => ['tax_regiao', 'tax_tipo_rede'],
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-location-alt',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => false,
            'exclude_from_search'   => true,
            'publicly_queryable'    => true,
            'show_in_rest'          => true,
            'rest_base'             => 'banco-cidades',
            'rest_controller_class' => 'WP_REST_Posts_Controller',
            'rewrite'               => ['slug' => 'banco-cidades'],
            'capability_type'       => 'post',
        ];

        register_post_type('banco_cidade', $args);
    }

    /**
     * Registrar Taxonomias
     */
    public function register_taxonomies() {
        // Taxonomia: Região
        $labels_regiao = [
            'name'              => 'Regiões',
            'singular_name'     => 'Região',
            'search_items'      => 'Buscar Regiões',
            'all_items'         => 'Todas as Regiões',
            'parent_item'       => 'Região Pai',
            'parent_item_colon' => 'Região Pai:',
            'edit_item'         => 'Editar Região',
            'update_item'       => 'Atualizar Região',
            'add_new_item'      => 'Adicionar Nova Região',
            'new_item_name'     => 'Nome da Nova Região',
            'menu_name'         => 'Regiões',
        ];

        $args_regiao = [
            'labels'            => $labels_regiao,
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_nav_menus' => true,
            'show_tagcloud'     => false,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'regiao'],
        ];

        register_taxonomy('tax_regiao', ['banco_cidade'], $args_regiao);

        // Taxonomia: Tipo de Rede
        $labels_rede = [
            'name'              => 'Tipos de Rede',
            'singular_name'     => 'Tipo de Rede',
            'search_items'      => 'Buscar Tipos de Rede',
            'all_items'         => 'Todos os Tipos de Rede',
            'parent_item'       => null,
            'parent_item_colon' => null,
            'edit_item'         => 'Editar Tipo de Rede',
            'update_item'       => 'Atualizar Tipo de Rede',
            'add_new_item'      => 'Adicionar Novo Tipo de Rede',
            'new_item_name'     => 'Nome do Novo Tipo de Rede',
            'menu_name'         => 'Tipos de Rede',
        ];

        $args_rede = [
            'labels'            => $labels_rede,
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_nav_menus' => true,
            'show_tagcloud'     => false,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'tipo-rede'],
        ];

        register_taxonomy('tax_tipo_rede', ['banco_cidade'], $args_rede);

        // Inserir termos padrão se não existirem
        $this->insert_default_terms();
    }

    /**
     * Inserir termos padrão nas taxonomias
     */
    private function insert_default_terms() {
        // Regiões do Brasil
        $regioes = ['Norte', 'Nordeste', 'Centro-Oeste', 'Sudeste', 'Sul'];
        foreach ($regioes as $regiao) {
            if (!term_exists($regiao, 'tax_regiao')) {
                wp_insert_term($regiao, 'tax_regiao');
            }
        }

        // Tipos de Rede
        $tipos_rede = ['Própria', 'Credenciada', 'Mista'];
        foreach ($tipos_rede as $tipo) {
            if (!term_exists($tipo, 'tax_tipo_rede')) {
                wp_insert_term($tipo, 'tax_tipo_rede');
            }
        }
    }
}
