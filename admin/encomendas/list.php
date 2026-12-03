<? 
	include "settings.inc.php";
	global $DB_host,$DB_user,$DB_pass,$DB_name;
	$db_link=db_opendb_conection($DB_host,$DB_user,$DB_pass);
	// Tratar dos dados submetidos na propria pagina
	// apagar
	$notify = 0;
	if(isset($_GET['x_id']) && $_GET['x_id'] > 0)
	{
		$x_id = $_GET['x_id'];
		
		if(isset($_GET['notify']) && $_GET['notify']==2)
		{
			
		}
		else
		{
			$rs=new DataObj;$rs2=new DataObj;$rs3=new DataObj;
			
			
			if($x_estado=='7' || $x_estado=='16') $sql='UPDATE encomendas SET Estado="'.$x_estado.'", IDGuia="'.$_GET['x_guia'].'", Data_Limite="'.date('Y-m-d H:i:s').'", Data_expedicao="'.date('Y-m-d H:i:s').'" WHERE ID = "'.$x_id.'"';
			else $sql='UPDATE encomendas SET Estado="'.$x_estado.'", IDGuia="'.$_GET['x_guia'].'", Data_Limite="'.date('Y-m-d H:i:s').'" WHERE ID = "'.$x_id.'"';
			
			
			$res = Runquery($db_link,$DB_name,$sql);
			if(!$res) echo db_error($db_link).$sql."<br>";
			
			
			if(intval($_GET['x_estado']) == 12)
			{
				
				$sql = '
						SELECT 
							e.ID_Cliente,
							e.enc_Nome_ent,
							e.enc_Apelido_ent,
							e.enc_Morada_ent,
							e.enc_Cidade_ent,
							e.enc_Codigo_Postal_ent,
							e.enc_Email_ent,
							e.enc_Telefone_ent,
							e.enc_Pais_ent
						FROM 
							encomendas e 

						WHERE 
							e.ID='.intval($_GET['x_id']);
				$rs->db_open($db_link,$DB_name,$sql);
				if(!$rs->EOF())
				{
					$ID_Cliente = $rs->db_data['ID_Cliente'];
					$enc_Nome_ent = $rs->db_data['enc_Nome_ent'];
					$enc_Apelido_ent = $rs->db_data['enc_Apelido_ent'];
					$enc_Morada_ent = $rs->db_data['enc_Morada_ent'];
					$enc_Cidade_ent = $rs->db_data['enc_Cidade_ent'];
					$enc_Codigo_Postal_ent = $rs->db_data['enc_Codigo_Postal_ent'];
					$enc_Email_ent = $rs->db_data['enc_Email_ent'];
					$enc_Telefone_ent = $rs->db_data['enc_Telefone_ent'];
					$enc_Pais_ent = $rs->db_data['enc_Pais_ent'];
					// $info_cli = cliente_perfil($ID_Cliente);
				}
				$rs->db_close();
				
				$sql = '
						SELECT 
							epr.Ref,
							epr.Nome,
							epr.Qtd,
							p.ID
						FROM 
							encomendas_produtos e
							INNER JOIN encomendas_produtos_rmas epr ON (epr.ID_PAI = e.ID_PAI AND epr.ID_Produto = e.ID_Produto)
							INNER JOIN products p ON p.ID = e.ID_Produto
						WHERE 
							e.ID_PAI='.intval($_GET['x_id']);
				$rs->db_open($db_link,$DB_name,$sql);
				if(!$rs->EOF())
				{
					while(!$rs->EOF())
					{
						$prod_id_rep = $rs->db_data['ID'];
						$Ref_rep = $rs->db_data['Ref'];
						$Nome_rep = $rs->db_data['Nome'];
						$ID_ORG_rep = $rs->db_data['ID_ORG'];
						$ID_Marca_rep = $rs->db_data['ID_Marca'];
												
						$sql = 'SELECT fam_id1, fam_id2, fam_id3, fam_id4 FROM filters_products WHERE prod_id='.$prod_id_rep;
						echo $sql.'<br>';
						$rs2->db_open($db_link,$DB_name,$sql);
						if(!$rs2->EOF())
						{
							$fam_id1 = $rs2->db_data['fam_id1'];
							$fam_id2 = $rs2->db_data['fam_id2'];
							$fam_id3 = $rs2->db_data['fam_id3'];
							$fam_id4 = $rs2->db_data['fam_id4'];
							
							if($fam_id4 > 0 && $fam_id3 > 0)
							{
								$modelo = get_family_info_name($fam_id4);
								$marca = get_family_info_name($fam_id3);
								
							}
							elseif($fam_id3 > 0 && $fam_id2 > 0)
							{
								$modelo = get_family_info_name($fam_id3);
								$marca = get_family_info_name($fam_id2);
								
							}
							elseif($fam_id2 > 0 && $fam_id1 > 0)
							{
								$modelo = get_family_info_name($fam_id2);
								$marca = get_family_info_name($fam_id1);
							}
							
							$grava_linhas[$marca][$modelo][] = array('marca' => $marca, 'modelo' => $modelo, 'reparacao' => $Nome_rep);
							
							
							
						}
						$rs2->db_close();
						
						$rs->db_next();
					}
				}
				$rs->db_close();
				
				
				print_r($grava_linhas);
				
				$sql = '
						INSERT INTO 
							rmas(
									ID_Cliente, 
									Grupo_ID, 
									m_estado, 
									m_origem, 
									tipo_reparacao_po, 
									tipo_reparacao_gl, 
									tipo_reparacao_gf, 
									tipo_reparacao_gr, 
									ndocumento, 
									tipo_reparacao, 
									cliente_telefone1, 
									cliente_telefone2, 
									cliente_nome, 
									cliente_sobrenome, 
									cliente_apelido, 
									cliente_morada, 
									cliente_cp, 
									cliente_username, 
									cliente_empresa, 
									cliente_nif, 
									codigo_desbloqueio, 
									m_padrao, 
									m_referencia, 
									m_marca, 
									m_modelo, 
									m_imei, 
									m_nserie, 
									software_dr, 
									software_rc, 
									software_na, 
									software_cg, 
									software_ci, 
									software_bl, 
									hardware_tp, 
									hardware_tnf, 
									hardware_lp, 
									hardware_lpb, 
									hardware_nc, 
									hardware_ssa, 
									hardware_sa, 
									hardware_sam, 
									hardware_sal, 
									hardware_saa, 
									hardware_nl, 
									hardware_ncrg, 
									hardware_ncrw, 
									hardware_svl, 
									hardware_cfnf, 
									hardware_cpnf, 
									hardware_bhn, 
									hardware_bvn, 
									hardware_bsn, 
									hardware_bof, 
									hardware_caj, 
									hardware_lsim, 
									hardware_lmsd, 
									hardware_lc, 
									m_avaria, 
									m_estado_equipamento, 
									m_estado_equipamento_text, 
									m_acessorios, 
									m_observacoes, 
									m_observacoestec, 
									m_valor, 
									envio_email_orcamento, 
									sel_local, 
									m_tecnico, 
									m_novo_imei,
									m_observacoestec_relatorio, 
									m_obsint, 
									m_pago, 
									total, 
									DataUpdate, 
									DataInsert
								)
								VALUES
								(
									"'.$ID_Cliente.'",
									"'.$info_cli['Grupo'].'",
									"2",
									"1",
									"",
									"",
									"",
									"",
									"",
									"Normal",
									"'.$enc_Telefone_ent.'",
									"",
									"'.$enc_Nome_ent.'",
									"",
									"'.$enc_Apelido_ent.'",
									"'.$enc_Morada_ent.'",
									"'.$enc_Codigo_Postal_ent.'",
									"'.$enc_Email_ent.'",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"3802756352498583",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"",
									"'.addslashes('a').'",
									"0",
									"",
									"",
									"",
									"",
									"0.00",
									"",
									"",
									"0",
									"",
									"",
									"",
									"",
									"0.00",
									"'.date('Y-m-d').'",
									"'.date('Y-m-d').'" 
								)
							';
				echo $sql;
				// $res = Runquery($db_link,$DB_name,$sql);
			}
			
			
			
			// echo '$x_estado:'.$x_estado.'<br>';
			/* if($x_estado == '7')
			{
						
				$sql = 'SELECT enc_Email, encomendas_produtos.ID_Produto,encomendas_produtos.Qtd,encomendas_produtos.Nome, encomendas_produtos.artist_id, encomendas_produtos.artist_ganho FROM encomendas INNER JOIN encomendas_produtos ON encomendas_produtos.ID_PAI = encomendas.ID WHERE encomendas.ID='.$x_id;
				
				$rs->db_open($db_link,$DB_name,$sql);
				if(!$rs->EOF())
				{
					while(!$rs->EOF())
					{
						$artist_id = $rs->db_data["artist_id"];
						$artist_ganho = $rs->db_data["artist_ganho"];
						$enc_Email = $rs->db_data["enc_Email"];
						$ID_Produto = $rs->db_data["ID_Produto"];
						$Produto_Qtd = $rs->db_data["Qtd"];
						$Nome = $rs->db_data["Nome"];
					
						$sql = 'SELECT encomenda_id FROM clientes_creditos WHERE encomenda_id='.$x_id.' AND prod_id='.$ID_Produto;
						// echo 'sql:'.$sql.'<br>';
						$rs2->db_open($db_link,$DB_name,$sql);
						if($rs2->EOF())
						{
							$artist_email = '';
							$sql = 'SELECT username FROM clientes WHERE ID='.$artist_id;
							$rs3->db_open($db_link,$DB_name,$sql);
							$artist_email = $rs3->db_data['username'];
							$rs3->db_close();
							
							$sql = 'INSERT clientes_creditos (encomenda_id, prod_id, cliente_id, tipo_credito, bloco_preco,bloco_data) VALUES("'.$x_id.'", "'.$ID_Produto.'", "'.$artist_id.'", 1, "'.($artist_ganho * $Produto_Qtd).'", "'.date('Y-m-d H:i:s').'" )';
							$res = Runquery($db_link,$DB_name,$sql);
							$id_acao = db_get_last_insert_id($db_link);
							$sql = 'INSERT clientes_creditos_lang (bloco_id, bloco_titulo, bloco_resumo, bloco_lang) VALUES("'.$id_acao.'", "'.$artist_id.' - '.$artist_email.'",  "'.$Nome.'",  "en")';
							$res = Runquery($db_link,$DB_name,$sql);
							
						}
						$rs2->db_close();
					
					$rs->db_next();				
					}				
				}
				$rs->db_close();	
				
				
			} */
			

			$enc_state = estado_encomenda($x_estado, $GLOBALS['admin_lang']);
			
			// print_r($enc_state);
			$notify = $enc_state['envia_mail'];
			

			
			$sql="Select * from encomendas_produtos WHERE ID_PAI=$x_id And Apagar = 0 And Estado!=8";
			$db_res=$rs->db_open($db_link,$DB_name,$sql);
			while(!$rs->EOF())
			{
				$ID_ENC=$rs->db_data["ID"];
				$tipo=$rs->db_data["Tipo"];
				$ID_Produto=$rs->db_data["ID_Produto"];
				$ID_Cliente=$rs->db_data["ID_Cliente"];
				$Estado_anterior=$rs->db_data["Estado"];
	
				$tipo=0;
				
				$sql='UPDATE encomendas_produtos SET Estado="'.$x_estado.'", Estado="'.$x_estado.'" WHERE ID = "'.$ID_ENC.'"';
				$res=Runquery($db_link,$DB_name,$sql);
				if(!$res)echo db_error($db_link).$sql."<br>";
				
				$rs->db_next();
			}
		}

	}
	if($flag==1)
	{
		foreach($_POST as $varName=> $value) 
		{
			$dv=$value;
			$str_id=substr($varName,strpos($varName,"_")+1);			
			if($str_id > 0 && substr_count($varName,"chk_") > 0)
			{
				$res=Runquery($db_link,$DB_name,"update encomendas set Estado=-1 WHERE ID=$str_id");
				if(!$res)echo db_error($db_link).$sql."<br>";
			}
		}; 
	}
	$pesq=0;
	if($_POST && ($_POST["f_id"] || $_POST["f_data1"] || $_POST["f_data2"] || $_POST["f_idcli"] || $_POST["f_contacto"] || $_POST["f_pagamento"] || $_POST["f_estado"] || $_POST["f_guia"] || $_POST["f_promos"]))
	{
		$pesq=1;
		$registos=SearchRecords();
		$reg="";
		while(!$registos->EOF()){if($reg)$reg.=",";$reg.=$registos->db_data["ID"];$registos->db_next();}
		$registos->db_close();
	}
	include "../layout/header.inc.php";	
	include "../layout/body.inc.php";
	
	
	
	?>    
	<link rel="stylesheet" type="text/css" href="sa.css" />
	<link rel="stylesheet" type="text/css" href="chosen.css?dp=<?php echo dumpacache?>" />
	<script language="JavaScript" src="sa.js"></script>
    <table class="t3" align="center" border=0 cellpadding=0 cellspacing=0>
	<tr>
		<td valign="top" align="left"><? ;
			include "../layout/menus.inc.php";
			
			
			if(isset($_POST["env_email"])){envia_email();}
			
			if($notify == 1)
			{				
				show_notify_area();
			}
			else
			{
			?>
	            <form action="list.php" method="post" name="lista_paginas" onSubmit="return checkFields()"><?

				show_page_tools(filter);
				if($reg || $pesq==1) show_content_list($reg);
				else show_content_list();
				
				show_page_bottom_tools();?>
				
                </form><?php
			}
			?>
		</td>
		<?php /* <td width="10px">&nbsp;</td>
    	<td valign="top"><? show_fast_tools();?></td> */?>
	</tr>
	</table>
	<script src="chosen.jquery.min.js" type="text/javascript"></script>
	<script type="text/javascript"> $(".chzn-select").chosen(); $(".chzn-select-deselect").chosen({allow_single_deselect:true}); </script>
<? 	include "../layout/bottom.inc.php";?>
