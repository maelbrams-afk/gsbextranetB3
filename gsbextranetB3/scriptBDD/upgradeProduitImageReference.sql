-- Migration à exécuter une seule fois sur une base existante.
-- Les anciens produits gardent une référence et une image NULL jusqu'à leur modification.
ALTER TABLE `produit`
  ADD COLUMN `reference` varchar(60) DEFAULT NULL AFTER `nom`,
  ADD COLUMN `image` varchar(255) DEFAULT NULL AFTER `reference`;
