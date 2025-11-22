--
-- Estructura de tabla para la tabla `azure_api_user`
--

CREATE TABLE `azure_api_user` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- PRIMARY KEY de la tabla `azure_api_user`
--
ALTER TABLE `azure_api_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de la tabla `azure_website_employee`
--
ALTER TABLE `azure_api_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;