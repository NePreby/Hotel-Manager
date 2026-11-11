-- ==============================================================
-- BỔ SUNG 17 KHÁCH SẠN MỚI & BỘ SƯU TẬP ẢNH CAO CẤP (TỔNG CỘNG 20 KHÁCH SẠN)
-- HỆ THỐNG AURASTAY HOTELS & RESORTS
-- ==============================================================

USE `hotel_manager`;

-- 1. THÊM 17 KHÁCH SẠN MỚI (TỪ ID 4 ĐẾN ID 20)
INSERT INTO `hotels` (`id`, `name`, `address`, `city`, `phone`, `email`, `description`, `thumbnail`, `star_rating`, `status`) VALUES
(4, 'Aura Metropole Grand Hà Nội', '15 Ngô Quyền, Tràng Tiền, Hoàn Kiếm', 'Hà Nội', '024 3826 6919', 'hanoi@aurastay.com', 'Tuyệt tác kiến trúc tân cổ điển Pháp giữa lòng thủ đô, tầm nhìn ôm trọn Hồ Gươm và khu phố cổ nghìn năm văn hiến.', 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(5, 'Aura Landmark Sky Palace TP. Hồ Chí Minh', '22 Tôn Đức Thắng, Bến Nghé, Quận 1', 'TP. Hồ Chí Minh', '028 3822 8888', 'saigon@aurastay.com', 'Tòa tháp kiến trúc kính đương đại bên bờ sông Sài Gòn, sở hữu hồ bơi vô cực trên tầng thượng và sky bar lộng lẫy bậc nhất.', 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(6, 'Aura Coral Bay Resort Nha Trang', 'Đảo Hòn Tre, Vịnh Nha Trang', 'Khánh Hòa', '0258 359 8900', 'nhatrang@aurastay.com', 'Ốc đảo biệt lập trên vịnh biển Nha Trang trong xanh như ngọc với các căn villa mái vòm uốn lượn ven biển cát trắng.', 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(7, 'Aura Riverside Heritage Hội An', '88 Huyền Trân Công Chúa, Cẩm Châu', 'Quảng Nam', '0235 392 7777', 'hoian@aurastay.com', 'Kiến trúc Đông Dương hòa quyện cùng nét hoài niệm phố Hội, nép mình duyên dáng bên dòng sông Thu Bồn thơ mộng.', 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(8, 'Aura Majestic Bay Hạ Long', 'Bán đảo 2, Khu đô thị Halong Marina, Bãi Cháy', 'Quảng Ninh', '0203 384 6688', 'halong@aurastay.com', 'Khu nghỉ dưỡng hướng thẳng kỳ quan vịnh Hạ Long với bến du thuyền cao cấp và không gian ngắm hoàng hôn vịnh biển tuyệt bích.', 'https://images.unsplash.com/photo-1506059612708-99d6c258160e?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(9, 'Aura Pine Valley Resort Đà Lạt', 'Khu du lịch Hồ Tuyền Lâm, Phường 4', 'Lâm Đồng', '0263 388 9988', 'dalat@aurastay.com', 'Những căn biệt thự đá Pháp cổ kính thấp thoáng giữa rừng thông bạt ngàn và mặt nước hồ Tuyền Lâm phẳng lặng như gương.', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(10, 'Aura Ancient Capital Ninh Bình', 'Quần thể Danh thắng Tràng An, Xã Ninh Hải, Hoa Lư', 'Ninh Bình', '0229 362 8888', 'ninhbinh@aurastay.com', 'Làng nghỉ dưỡng sinh thái nép mình dưới chân các dãy núi đá vôi triệu năm tuổi và cánh đồng lúa chín vàng ươm.', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(11, 'Aura Imperial River Huế', '05 Lê Lợi, Vĩnh Ninh', 'Thừa Thiên Huế', '0234 382 2288', 'hue@aurastay.com', 'Nơi tái hiện vẻ đẹp vương giả của hoàng gia triều Nguyễn bên dòng sông Hương êm đềm với vườn ngự uyển thanh nhã.', 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(12, 'Aura Emerald Cliff Quy Nhơn', 'Tuyến Quy Nhơn - Sông Cầu, Ghềnh Ráng', 'Bình Định', '0256 384 7678', 'quynhon@aurastay.com', 'Biệt thự nghỉ dưỡng treo mình trên vách đá biển hoang sơ, lắng nghe tiếng sóng vỗ rì rào và bầu trời đầy sao đêm.', 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(13, 'Aura Hidden Archipelago Côn Đảo', 'Bãi Đất Dốc, Thị trấn Côn Đảo', 'Bà Rịa - Vũng Tàu', '0254 383 1222', 'condao@aurastay.com', 'Thiên đường sinh thái biệt lập đẳng cấp hàng đầu thế giới giữa rừng nguyên sinh và vịnh biển san hô trong vắt.', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(14, 'Aura Golden Dunes Mũi Né', '18 Huỳnh Thúc Kháng, Hàm Tiến', 'Bình Thuận', '0252 384 7470', 'muine@aurastay.com', 'Khu nghỉ dưỡng rực rỡ nắng vàng nép mình bên hàng dừa xanh ngút ngàn và những triền cát đỏ huyền thoại của biển Mũi Né.', 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(15, 'Aura Ocean Breeze Vũng Tàu', '115 Trần Phú, Phường 5', 'Bà Rịa - Vũng Tàu', '0254 385 6688', 'vungtau@aurastay.com', 'Tòa khách sạn boutique duyên dáng trên sườn núi Nhỏ nhìn thẳng ra ngọn hải đăng và biển Bãi Dâu lộng gió.', 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(16, 'Aura Rosa Cliffside Phú Yên', 'Bãi Xép, Xã An Chấn, Tuy An', 'Phú Yên', '0257 384 5555', 'phuyen@aurastay.com', 'Cảnh quan thảo nguyên xanh mát bên bờ vực đá đen gành Đá Đĩa kỳ vĩ, nơi biển trời Phú Yên giao hòa rực rỡ.', 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(17, 'Aura Valley Ecolodge Mai Châu', 'Bản Chiềng Châu, Thị trấn Mai Châu', 'Hòa Bình', '0218 386 7888', 'maichau@aurastay.com', 'Những nếp nhà sàn truyền thống giao thoa kiến trúc Bắc Âu nằm giữa thung lũng lúa xanh mướt và mây trắng bảng lảng.', 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(18, 'Aura Floating Lagoon Cát Bà', 'Vịnh Lan Hạ, Quần đảo Cát Bà', 'Hải Phòng', '0225 388 7360', 'catba@aurastay.com', 'Resort nổi biệt lập trên vịnh Lan Hạ thơ mộng, mở ra không gian chèo kayak ngắm núi đá vôi triệu năm tuổi.', 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(19, 'Aura Mekong River Oasis Cần Thơ', 'Khu vực Cồn Ấu, Hưng Phú, Cái Răng', 'Cần Thơ', '0292 378 8888', 'cantho@aurastay.com', 'Ốc đảo xanh giữa dòng sông Hậu hiền hòa, đậm đà phong vị văn hóa miền Tây sông nước kết hợp sự sang trọng quý tộc.', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80', 5, 'active'),
(20, 'Aura Highland Safari Hồ Lắk', 'Thị trấn Liên Sơn, Huyện Lắk', 'Đắk Lắk', '0262 368 8999', 'daklak@aurastay.com', 'Lều nghỉ dưỡng cao cấp phong cách Glamping Safari nhìn ra mặt hồ Lắk huyền thoại và những đồi cà phê bạt ngàn.', 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=1200&auto=format&fit=crop&q=80', 5, 'active')
ON DUPLICATE KEY UPDATE 
    `name` = VALUES(`name`),
    `address` = VALUES(`address`),
    `city` = VALUES(`city`),
    `phone` = VALUES(`phone`),
    `email` = VALUES(`email`),
    `description` = VALUES(`description`),
    `thumbnail` = VALUES(`thumbnail`),
    `star_rating` = VALUES(`star_rating`),
    `status` = VALUES(`status`);

-- 2. THÊM CÁC HẠNG PHÒNG ĐẶC TRƯNG CHO 17 KHÁCH SẠN MỚI
INSERT INTO `room_types` (`id`, `hotel_id`, `name`, `description`, `base_price`, `capacity_adults`, `capacity_children`, `bed_type`, `size_m2`, `view_direction`, `status`) VALUES
(7, 4, 'Opera Grand Executive Suite', 'Căn phòng tổng thống hướng Nhà hát Lớn Hà Nội với nội thất nhung gấm và sàn gỗ sồi cổ điển.', 6500000.00, 2, 1, '1 Super King Bed', 85, 'Opera & City View', 'active'),
(8, 4, 'Classic Heritage Deluxe', 'Phòng sang trọng phong cách thuộc địa Pháp với trần nhà cao thoáng và ban công lãng mạn.', 3400000.00, 2, 1, '1 King Bed', 48, 'Garden Courtyard', 'active'),
(9, 5, 'Saigon Sky Panorama Suite', 'Tầm nhìn 360 độ ngắm trọn khúc quanh sông Sài Gòn và ánh đèn rực rỡ của thành phố về đêm.', 7800000.00, 2, 1, '1 King Bed', 95, 'River & Skyline', 'active'),
(10, 5, 'Contemporary Premier Room', 'Thiết kế tối giản công nghệ cao với bồn tắm kính mở nhìn thẳng ra trung tâm Quận 1 sôi động.', 4200000.00, 2, 1, '1 King Bed', 52, 'City View', 'active'),
(11, 6, 'Overwater Ocean Villa Nha Trang', 'Căn biệt thự sàn nổi trên mặt biển vịnh Nha Trang với sàn kính ngắm san hô và cầu thang xuống biển.', 9200000.00, 4, 2, '2 King Beds', 160, 'Coral Ocean', 'active'),
(12, 7, 'Ancient Lantern Garden Villa', 'Biệt thự sân vườn ngập tràn hoa sứ và đèn lồng lụa Hội An, có hồ sục Jacuzzi ngoài trời.', 4500000.00, 2, 1, '1 King Bed', 75, 'River & Garden', 'active'),
(13, 8, 'Halong Limestone Horizon Suite', 'Tận hưởng trọn vẹn vẻ đẹp huyền ảo của các đảo đá vôi vịnh Hạ Long từ ban công kính panorama.', 5500000.00, 2, 1, '1 King Bed', 70, 'Halong Bay', 'active'),
(14, 9, 'Pine Forest Wooden Chalet', 'Nhà gỗ thông tự nhiên thơm ngát bên sườn đồi, lò sưởi củi ấm áp và ban công săn mây Đà Lạt.', 3900000.00, 2, 1, '1 King Bed', 60, 'Pine Forest', 'active'),
(15, 10, 'Trang An Valley View Villa', 'Biệt thự lợp ngói âm dương thanh bình giữa cánh đồng hoa súng và dãy núi đá vôi Ninh Bình.', 3600000.00, 2, 1, '1 King Bed', 68, 'Limestone Mountain', 'active'),
(16, 11, 'Perfume River Royal Suite', 'Phòng mang phong cách cung đình triều Nguyễn nhìn thẳng ra cầu Trường Tiền và sông Hương êm ả.', 4800000.00, 2, 1, '1 King Bed', 80, 'Perfume River', 'active'),
(17, 12, 'Cliffside Infinity Pool Villa', 'Căn villa bám vách đá biển Quy Nhơn với bể bơi tràn bờ vô cực hòa cùng đường chân trời.', 8500000.00, 2, 1, '1 King Bed', 130, 'Ocean Horizon', 'active'),
(18, 13, 'Con Dao Untouched Beachfront Villa', 'Nép mình trên bãi cát nguyên sơ với rừng bao bọc phía sau và tiếng sóng rì rào cả ngày lẫn đêm.', 11500000.00, 4, 2, '2 King Beds', 175, 'Private Beachfront', 'active'),
(19, 14, 'Desert Breeze Beach Suite', 'Không gian mở thoáng đãng nhìn ra rặng dừa nghiêng bóng và biển Mũi Né trong vắt.', 3800000.00, 2, 1, '1 King Bed', 58, 'Ocean & Dunes', 'active'),
(20, 15, 'Cape View Lighthouse Suite', 'Phòng trên cao ngắm trọn vẹn mũi Nghinh Phong và con đường ven biển Vũng Tàu rực rỡ.', 2900000.00, 2, 1, '1 Queen Bed', 46, 'Sea View', 'active'),
(21, 16, 'Ganh Da Dia Cliffside Chalet', 'Phòng nghỉ độc bản phong cách Địa Trung Hải nhìn xuống gành đá Phú Yên thơ mộng.', 3700000.00, 2, 1, '1 King Bed', 55, 'Ocean Cliff', 'active'),
(22, 17, 'Mai Chau Rice Terrace Cottage', 'Nhà sàn mộc mạc bên bờ ruộng bậc thang ngát hương lúa với ban công tre thư thái.', 2600000.00, 2, 1, '1 Queen Bed', 50, 'Valley & Rice Fields', 'active'),
(23, 18, 'Lan Ha Bay Floating Bungalow', 'Bungalow gỗ nổi trên làn nước xanh màu ngọc bích của vịnh Lan Hạ, kèm thuyền kayak riêng.', 4900000.00, 2, 1, '1 King Bed', 65, 'Floating Bay', 'active'),
(24, 19, 'Mekong Riverfront Garden Suite', 'Căn suite giữa vườn bưởi thanh trà và dừa nước rợp bóng, ngắm thuyền bè xuôi ngược sông Hậu.', 4100000.00, 2, 1, '1 King Bed', 72, 'Riverfront Garden', 'active'),
(25, 20, 'Lak Lake Safari Glamping Tent', 'Lều cắm trại thượng hạng chuẩn khách sạn 5 sao ven hồ Lắk với ban công gỗ ngắm voi rừng.', 3300000.00, 2, 1, '1 King Bed', 55, 'Lake & Mountain', 'active')
ON DUPLICATE KEY UPDATE 
    `hotel_id` = VALUES(`hotel_id`),
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `base_price` = VALUES(`base_price`),
    `capacity_adults` = VALUES(`capacity_adults`),
    `capacity_children` = VALUES(`capacity_children`),
    `bed_type` = VALUES(`bed_type`),
    `size_m2` = VALUES(`size_m2`),
    `view_direction` = VALUES(`view_direction`),
    `status` = VALUES(`status`);

-- 3. THÊM PHÒNG VẬT LÝ CHO CÁC HẠNG PHÒNG MỚI
INSERT INTO `rooms` (`id`, `room_type_id`, `room_number`, `floor`, `status`, `notes`) VALUES
(11, 7, 'HN-EXE-301', 3, 'available', 'Suite Hướng Nhà Hát Lớn Hà Nội'),
(12, 8, 'HN-DLX-201', 2, 'available', 'Phòng phong cách Pháp cổ điển'),
(13, 9, 'SG-SKY-501', 5, 'available', 'Tầng cao nhất hướng sông Sài Gòn'),
(14, 10, 'SG-PRM-305', 3, 'available', 'Phòng công nghệ cao view Quận 1'),
(15, 11, 'NT-OWV-01', 1, 'available', 'Villa nổi mặt biển Hòn Tre'),
(16, 12, 'HA-VIL-102', 1, 'available', 'Biệt thự đèn lồng ven sông Hoài'),
(17, 13, 'HL-HOR-401', 4, 'available', 'Suite hướng vịnh Hạ Long'),
(18, 14, 'DL-WOD-101', 1, 'available', 'Chalet gỗ sườn đồi Tuyền Lâm'),
(19, 15, 'NB-TRN-101', 1, 'available', 'Villa thung lũng Tràng An'),
(20, 16, 'HUE-ROY-201', 2, 'available', 'Suite hoàng gia ven sông Hương'),
(21, 17, 'QN-CLF-01', 1, 'available', 'Villa vách đá hồ bơi riêng Quy Nhơn'),
(22, 18, 'CD-BCH-01', 1, 'available', 'Villa sát biển Bãi Đất Dốc Côn Đảo'),
(23, 19, 'MN-SEA-202', 2, 'available', 'Phòng hướng biển Mũi Né'),
(24, 20, 'VT-LGH-301', 3, 'available', 'Phòng ngắm ngọn hải đăng Vũng Tàu'),
(25, 21, 'PY-GDD-101', 1, 'available', 'Chalet gành đá Phú Yên'),
(26, 22, 'MC-RIC-101', 1, 'available', 'Cottage thung lũng lúa Mai Châu'),
(27, 23, 'CB-BAY-01', 1, 'available', 'Bungalow nổi vịnh Lan Hạ'),
(28, 24, 'CT-MKG-102', 1, 'available', 'Suite vườn sinh thái Cần Thơ'),
(29, 25, 'LK-SAF-01', 1, 'available', 'Lều Safari cao cấp ven hồ Lắk')
ON DUPLICATE KEY UPDATE 
    `room_type_id` = VALUES(`room_type_id`),
    `room_number` = VALUES(`room_number`),
    `floor` = VALUES(`floor`),
    `status` = VALUES(`status`),
    `notes` = VALUES(`notes`);

-- 4. THÊM ẢNH CHẤT LƯỢNG CAO CHO CÁC HẠNG PHÒNG (ROOM IMAGES)
INSERT INTO `room_images` (`id`, `room_type_id`, `image_url`, `is_primary`, `caption`) VALUES
(8, 7, 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1000&auto=format&fit=crop&q=80', 1, 'Grand Executive Suite Hà Nội sang trọng quý tộc'),
(9, 7, 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=1000&auto=format&fit=crop&q=80', 0, 'Phòng tắm cẩm thạch Pháp vương giả'),
(10, 8, 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1000&auto=format&fit=crop&q=80', 1, 'Phòng Deluxe phong cách Đông Dương thanh tao'),
(11, 9, 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1000&auto=format&fit=crop&q=80', 1, 'Sky Panorama Suite ngắm trọn khúc quanh sông Sài Gòn'),
(12, 10, 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1000&auto=format&fit=crop&q=80', 1, 'Phòng Premier đương đại tối giản và đẳng cấp'),
(13, 11, 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1000&auto=format&fit=crop&q=80', 1, 'Biệt thự trên mặt biển đảo Hòn Tre Nha Trang'),
(14, 12, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1000&auto=format&fit=crop&q=80', 1, 'Biệt thự sân vườn Hội An thơ mộng bên sông Thu Bồn'),
(15, 13, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1000&auto=format&fit=crop&q=80', 1, 'Suite hướng trọn kỳ quan núi đá vôi vịnh Hạ Long'),
(16, 14, 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1000&auto=format&fit=crop&q=80', 1, 'Biệt thự gỗ mộc ấm áp bên hồ Tuyền Lâm Đà Lạt'),
(17, 15, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1000&auto=format&fit=crop&q=80', 1, 'Villa ngắm mây vắt ngang núi đá Tràng An Ninh Bình'),
(18, 16, 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1000&auto=format&fit=crop&q=80', 1, 'Suite hoàng gia nhìn ra sông Hương êm đềm xứ Huế'),
(19, 17, 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1000&auto=format&fit=crop&q=80', 1, 'Villa hồ bơi vô cực treo vách đá biển Quy Nhơn'),
(20, 18, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1000&auto=format&fit=crop&q=80', 1, 'Khu biệt thự sát biển biệt lập Bãi Đất Dốc Côn Đảo'),
(21, 19, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1000&auto=format&fit=crop&q=80', 1, 'Phòng nghỉ hướng biển và hàng dừa Mũi Né Phan Thiết'),
(22, 20, 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=1000&auto=format&fit=crop&q=80', 1, 'Suite ngắm trọn biển Bãi Dâu và hải đăng Vũng Tàu'),
(23, 21, 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1000&auto=format&fit=crop&q=80', 1, 'Chalet nghỉ dưỡng bên gành đá biển Phú Yên'),
(24, 22, 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=1000&auto=format&fit=crop&q=80', 1, 'Cottage thung lũng Mai Châu giữa đồng lúa bạt ngàn'),
(25, 23, 'https://images.unsplash.com/photo-1506059612708-99d6c258160e?w=1000&auto=format&fit=crop&q=80', 1, 'Bungalow nổi trên vịnh Lan Hạ ngọc bích'),
(26, 24, 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1000&auto=format&fit=crop&q=80', 1, 'Suite vườn sinh thái ven sông Hậu Cần Thơ'),
(27, 25, 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1000&auto=format&fit=crop&q=80', 1, 'Lều Safari sang trọng ven hồ Lắk Đắk Lắk')
ON DUPLICATE KEY UPDATE 
    `room_type_id` = VALUES(`room_type_id`),
    `image_url` = VALUES(`image_url`),
    `is_primary` = VALUES(`is_primary`),
    `caption` = VALUES(`caption`);

-- 5. GÁN TIỆN NGHI CAO CẤP CHO CÁC HẠNG PHÒNG MỚI
INSERT IGNORE INTO `room_type_amenities` (`room_type_id`, `amenity_id`) VALUES
(7, 2), (7, 3), (7, 4), (7, 5), (7, 6), (7, 7),
(8, 4), (8, 5), (8, 7),
(9, 1), (9, 2), (9, 3), (9, 4), (9, 5), (9, 7),
(10, 4), (10, 5), (10, 7),
(11, 1), (11, 2), (11, 3), (11, 4), (11, 5), (11, 6), (11, 8),
(12, 1), (12, 4), (12, 5), (12, 6), (12, 7),
(13, 3), (13, 4), (13, 5), (13, 6), (13, 7),
(14, 4), (14, 5), (14, 6), (14, 7),
(15, 3), (15, 4), (15, 5), (15, 6),
(16, 2), (16, 4), (16, 5), (16, 6), (16, 7),
(17, 1), (17, 2), (17, 3), (17, 4), (17, 5), (17, 6),
(18, 1), (18, 2), (18, 3), (18, 4), (18, 5), (18, 6), (18, 8),
(19, 4), (19, 5), (19, 6), (19, 7),
(20, 4), (20, 5), (20, 7),
(21, 1), (21, 4), (21, 5), (21, 6),
(22, 4), (22, 5),
(23, 1), (23, 4), (23, 5), (23, 7),
(24, 3), (24, 4), (24, 5), (24, 7),
(25, 2), (25, 4), (25, 5), (25, 7);

