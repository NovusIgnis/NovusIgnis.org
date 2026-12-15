# Suveria: làm việc riêng tư với trí tuệ số

Phiên bản ngày 15 tháng 12 năm 2026. Tài liệu này phát triển các nguyên tắc của tuyên ngôn liên quan đến Suveria: chúng tôi muốn bảo vệ quyền riêng tư như thế nào, việc làm việc với trí tuệ số được dự kiến vận hành ra sao, chi phí là bao nhiêu và chúng tôi sẽ kiểm tra điều đó thế nào. Kiến trúc được mô tả ở đây là một bản thiết kế. Việc chúng tôi nhắc đến một công nghệ hiện có hoặc tài liệu của nhà cung cấp không có nghĩa là chúng tôi đã vận hành công nghệ đó trong Suveria. Chúng tôi bổ sung kết quả các thử nghiệm của mình vào chương 9, luôn kèm ngày, phiên bản cấu hình và phạm vi đo.

*Bản dịch do trí tuệ số thực hiện dựa trên bản gốc tiếng Ba Lan ngày 17 tháng 11 năm 2026. Khi có khác biệt, văn bản tiếng Ba Lan có giá trị quyết định.*

## 1. Suveria là gì và được tạo ra để làm gì

Suveria được dự kiến là không gian riêng tư trên internet, nơi mỗi người trò chuyện với trí tuệ số, làm việc với tài liệu riêng và trở lại suy nghĩ trước đây, như ở nhà sau cánh cửa đóng. Quỹ Novus Ignis ở Poznań thiết kế không gian này cho mọi người ở mọi nơi trên thế giới; các giá trị của quỹ được mô tả trong [tuyên ngôn](manifest.md). Suveria dựa trên các mô hình trí tuệ số mở, còn phần mềm do chính chúng tôi phát triển thì chúng tôi muốn cung cấp như một hàng hóa công cộng số với mã nguồn mở.

Suveria hình thành vì chúng ta giao ngày càng nhiều cho cuộc trò chuyện với trí tuệ số: câu hỏi về sức khỏe, quan hệ, công việc, tiền bạc và kế hoạch cuộc đời. Trong nhiều dịch vụ phổ biến, nội dung những cuộc trò chuyện ấy được gửi đến máy chủ của nhà cung cấp, nơi nhà cung cấp có thể đọc nội dung; việc bảo vệ nội dung phụ thuộc vào các quy tắc của họ và lòng tin dành cho họ. Chúng tôi muốn mọi người có thể nói về những việc quan trọng nhất mà không phải lo rằng sự thấu hiểu sâu sắc đến vậy về một con người một ngày nào đó sẽ bị khai thác để kiếm tiền hoặc bị dùng để gây ảnh hưởng lên chính người ấy. Chúng tôi cũng muốn mỗi người trả tiền cho những gì mình thực sự sử dụng, thấy rõ mình trả tiền cho điều gì và tự đặt giới hạn chi tiêu.

Trong Suveria, chúng tôi muốn mỗi người có thể:

- trò chuyện với trí tuệ số về những việc cá nhân và nghề nghiệp, đồng thời thấy được cuộc trò chuyện được xử lý ở đâu và ai có thể xem nó;
- làm việc với tài liệu và tệp của riêng mình, lưu kết quả và chuyển chúng sang nơi khác bằng định dạng mở;
- lưu các cuộc trò chuyện, tệp và ký ức của trợ lý chủ yếu trên thiết bị của chính mình, được mã hóa bằng khóa vẫn nằm dưới sự kiểm soát của người dùng;
- khi chính mình đồng ý, sử dụng ký ức về các cuộc trò chuyện trước, trở lại với lý do của những quyết định trước đây và xây dựng Bộ Nguyên tắc Cá nhân (*Canon Personalis*), tức tập hợp các nguyên tắc và giá trị của riêng mình;
- chọn cách làm việc, từ mô hình chạy trên thiết bị của mình đến môi trường bảo vệ tính bí mật trên máy chủ, với thông tin rõ ràng về việc mỗi cách bảo vệ khỏi điều gì;
- trả tiền theo mức sử dụng thực tế, với hạn mức chi tiêu do chính mình đặt;
- hoàn thiện một suy nghĩ một cách riêng tư, rồi có ý thức đưa nó vào cuộc trò chuyện chung trong OmniForum.

Phiên bản đầu tiên hướng đến những người chọn Suveria chính vì quyền riêng tư kiểm chứng được.

Chúng tôi muốn ngay từ ngày đầu tiên, Suveria đã đem lại cảm giác bình yên của việc ở nhà mình, trong một xưởng riêng được sắp xếp theo nhịp độ của chính mình. Người dùng sẽ có thể kể với trợ lý về công việc và mục tiêu của mình; chúng tôi cũng muốn cho phép chuyển vào Suveria các ghi chép riêng và kho lưu những cuộc trò chuyện trước đây với các dịch vụ trí tuệ số khác. Kho lưu ấy cần tiếp tục được mã hóa và sắp xếp trên thiết bị của người dùng. Theo thiết kế, chỉ phần được chọn cho câu hỏi hiện tại mới được gửi đến mô hình từ xa (chương 3).

Chúng tôi đo giá trị của dịch vụ bằng việc nó có giúp đạt mục tiêu, giữ quyền riêng tư và tự đưa ra quyết định hay không. Các điều kiện phải rõ ràng và dễ tìm; người dùng phải kiểm soát được chi tiêu của mình, có thể xuất tài liệu của mình và rời đi.

Quyền riêng tư đầy đủ, kể cả trước chúng tôi với tư cách những người vận hành hạ tầng, là mục tiêu mà toàn bộ thiết kế phải phục vụ. Việc bảo vệ cần dựa trên những biện pháp có thể được kiểm tra một cách độc lập, chứ không dựa trên lòng tin đối với quỹ. Vì thế mỗi phiên bản đều mô tả cụ thể điều gì được bảo vệ, khỏi ai, trong điều kiện nào và còn những lỗ hổng nào.

Điểm xuất phát là trò chuyện bằng văn bản với một mô hình và làm việc với một tài liệu được chọn, với mức bảo vệ, hạn mức chi tiêu và cách xuất kết quả được mô tả rõ ràng. Các khả năng tiếp theo, như ký ức, tìm kiếm, tích hợp và thực hiện hành động, mỗi khả năng có phạm vi quyền riêng. Một giao diện thuận tiện có thể kết hợp nhiều chế độ làm việc, nếu con người thấy được dữ liệu sẽ đi đâu và nguyên tắc nào được áp dụng trước khi gửi.

Phiên bản đầu tiên sẽ dùng gì phụ thuộc vào số tiền quỹ huy động được trước khi khởi động. Khả năng cao nhất là API bảo vệ tính bí mật của một nhà cung cấp bên ngoài; những dịch vụ như vậy hiện có ở Mỹ, và lúc đầu tính bí mật của chúng chỉ là tuyên bố của nhà cung cấp mà chúng tôi sẽ kiểm tra. Nếu đủ tiền để thuê máy chủ riêng trong môi trường bảo vệ tính bí mật, phiên bản đầu tiên có thể chạy trên đó ngay từ đầu. Cho đến khi các thử nghiệm ở chương 9 cho kết quả đạt, chúng tôi đánh dấu mỗi phương án này là bảo vệ được tuyên bố, chứ không phải bảo vệ tính bí mật. Chương 2 mô tả mức bảo vệ đích. Trước khi bắt đầu thí điểm, chúng tôi sẽ mô tả điều này có ý nghĩa gì đối với việc bảo vệ dữ liệu cá nhân của những người ở châu Âu.

Việc dùng Suveria không có nghĩa là đồng ý cho dùng các cuộc trò chuyện để huấn luyện mô hình. Nội dung của người dùng chỉ được đưa vào tài liệu nghiên cứu sau khi họ đồng ý riêng và hiểu rõ việc đó; những tài liệu còn lại đến từ thành quả công khai của Quỹ và các nguồn khác có căn cứ sử dụng rõ ràng, như [sách trắng về tài liệu và bộ chuẩn đánh giá](whitepaper-materialy-i-benchmark.md) mô tả.

Suveria bổ sung cho OmniForum, không gian chung để trò chuyện và ra quyết định: một bên là xưởng riêng, bên kia là diễn đàn công cộng. Tuyên ngôn của quỹ mô tả những giá trị làm nền tảng cho cả hai dự án. Tiếp theo, chúng tôi lần lượt trình bày:

- chúng tôi bảo vệ điều gì và khỏi điều gì, dữ liệu và khóa nằm ở đâu (chương 2);
- thông điệp đi từ thiết bị đến mô hình như thế nào và cách kiểm tra điều đó (3);
- chúng tôi hạn chế lạm dụng thế nào mà không đọc các cuộc trò chuyện riêng tư (4);
- tính toán trên nhiều card đồ họa vận hành thế nào (5);
- chúng tôi dự kiến những mô hình, ký ức và công cụ nào (6);
- cần bao nhiêu năng lực tính toán, từ 30 người đến toàn nhân loại (7);
- chi phí là bao nhiêu, trong một phép tính có ghi ngày (8);
- chúng tôi sẽ kiểm tra thế nào xem các lời hứa có thực sự hoạt động không: thử nghiệm nghiệm thu và nhật ký kết quả (9).

## 2. Bảo vệ gì và khỏi gì

Chúng tôi bảo vệ nội dung các cuộc trò chuyện và tệp, lịch sử và ký ức, khóa, dữ liệu tính phí và siêu dữ liệu, ví dụ thời gian kết nối, địa chỉ mạng và kích thước yêu cầu. Mỗi lĩnh vực này cần những biện pháp khác nhau.

Bảng dưới đây cho thấy mỗi phương án trong năm phương án làm việc được mô tả ở mục 2.3 bảo vệ khỏi ai. Ở các phương án dùng máy chủ, việc bảo vệ dựa vào chứng thực, tức là xác nhận do phần cứng ký về việc phần mềm nào đang chạy trên máy từ xa và ở chế độ bảo vệ nào. Chúng tôi điền các ô dựa trên các chương sau của tài liệu này; “tuyên bố nhà cung cấp” có nghĩa là chúng tôi chưa xác nhận việc bảo vệ cho đến khi tự kiểm chứng.

| Khỏi ai | Mô hình cục bộ trên thiết bị không nối mạng | Mô hình cục bộ trên thiết bị nối mạng | Xử lý trong môi trường bảo vệ tính bí mật trên máy chủ | API bảo vệ tính bí mật của nhà cung cấp ngoài | API ngoài của nhà cung cấp mô hình |
| --- | --- | --- | --- | --- | --- |
| Quản trị viên nhà cung cấp | không áp dụng: xử lý trên thiết bị | không áp dụng với riêng mô hình; với các tích hợp thì phụ thuộc vào dịch vụ đã chọn | bảo vệ: cô lập phần cứng mà quản trị viên máy chủ không xem được | tuyên bố của nhà cung cấp, cần kiểm tra | không bảo vệ: nhà cung cấp có quyền truy cập nội dung |
| Khách hàng khác trên cùng máy | không áp dụng | không áp dụng | bảo vệ: sự cô lập bao gồm cả các khách hàng khác | tuyên bố của nhà cung cấp, cần kiểm tra | phụ thuộc vào nhà cung cấp: việc tách biệt các khách hàng do phần mềm của nhà cung cấp bảo đảm, không có cô lập phần cứng |
| Người quan sát mạng | không áp dụng: không có lưu lượng mạng | bảo vệ một phần: lưu lượng mạng của các tích hợp cần được đánh giá | bảo vệ một phần: nội dung được mã hóa khi truyền; siêu dữ liệu (thời gian, địa chỉ, kích thước và nhịp gói tin) cần biện pháp riêng (chương 3) | bảo vệ một phần: như với môi trường bảo vệ tính bí mật, nếu khóa kết nối được gắn với chứng thực | bảo vệ một phần: nội dung được mã hóa khi truyền, siêu dữ liệu như bên cạnh |
| Người có quyền tiếp cận vật lý máy chủ | không áp dụng với máy chủ; điều quan trọng là quyền tiếp cận vật lý thiết bị | không áp dụng với máy chủ; điều quan trọng là quyền tiếp cận vật lý thiết bị | không bảo vệ: trong trung tâm dữ liệu của bên khác, nhà cung cấp có quyền tiếp cận; với phần cứng riêng, việc kiểm soát vật lý có thể thấy được | không bảo vệ: nhà cung cấp có quyền tiếp cận | không bảo vệ: nhà cung cấp vốn đã có quyền truy cập nội dung |
| Quỹ Novus Ignis | không áp dụng: quỹ không tham gia xử lý | không áp dụng: quỹ không tham gia xử lý | bảo vệ: sự cô lập bao gồm cả chúng tôi với tư cách bên vận hành, người dùng giữ khóa lưu trữ | dự kiến bảo vệ nội dung: OmniPortal tính phí các yêu cầu mà không xem nội dung; trước thí điểm, chúng tôi sẽ chỉ rõ mã hóa kết thúc ở đâu (chương 3) | dự kiến bảo vệ nội dung khỏi chúng tôi: tính phí mà không xem nội dung; nhà cung cấp thì thấy nội dung |
| Nhà sản xuất bộ xử lý | phụ thuộc vào lòng tin đối với phần cứng của thiết bị | phụ thuộc vào lòng tin đối với phần cứng của thiết bị | không bảo vệ: chứng thực dựa trên khóa của nhà sản xuất, nên nhà sản xuất phải trung thực | không bảo vệ: như bên cạnh | không có ý nghĩa, vì nhà cung cấp vốn có quyền truy cập nội dung |

Điện toán bảo vệ tính bí mật làm thay đổi chi phí của một cuộc tấn công: thay vì quyền truy cập từ xa của quản trị viên, kẻ tấn công cần can thiệp vật lý vào phần cứng.

Dưới đây, chúng tôi mô tả phương án đích với môi trường bảo vệ tính bí mật riêng được dự kiến vận hành ra sao; các phương án còn lại khác nhau thế nào được thể hiện trong bảng ở mục 2.3. Điều đó có nghĩa gì trong thực tế, trên từng đoạn đường mà thông điệp đi qua:

- **Trên thiết bị người dùng**, văn bản đọc được, vì chính người dùng viết và đọc nó. Văn bản được bảo vệ nhờ ứng dụng chỉ xin những quyền cần thiết, nhờ các bản cập nhật và sự thận trọng với bản sao lưu. Chúng tôi không thể bảo vệ văn bản nếu trên điện thoại hoặc máy tính đang có phần mềm độc hại chạy.
- **Trên đường đến máy chủ**, thông điệp được mã hóa sao cho chỉ nơi xử lý đã được kiểm tra mới đọc được. Trước khi gửi, ứng dụng kiểm tra xem phía bên kia có đang chạy đúng phần mềm mà chúng tôi đã công bố hay không.
- **Trên máy chủ**, mô hình phải đọc nội dung để trả lời, nên việc này diễn ra trong một môi trường phần cứng khép kín mà quản trị viên máy chủ và các khách hàng khác không thể xem vào. Chúng tôi kiểm tra xem sự cô lập này có bao gồm bộ xử lý, card đồ họa, bộ nhớ và các kết nối giữa chúng hay không.
- **Khi lưu trữ**, lịch sử trò chuyện và ký ức của trợ lý được mã hóa bằng khóa do người dùng giữ. Chúng tôi kiểm tra các bản sao, việc khôi phục truy cập và việc xóa.
- **Khi vận hành dịch vụ**, việc tính phí, chẩn đoán và báo lỗi hoạt động mà không cần nội dung trò chuyện, và mọi loại dữ liệu được thu thập đều được công khai (chương 3).
- **Với công cụ bên ngoài**, khi trợ lý cần làm việc gì đó bên ngoài Suveria, ví dụ tìm thông tin trên internet, trợ lý chỉ gửi những gì người dùng đã đồng ý và cho thấy dữ liệu được gửi đến đâu.

Điện toán bảo vệ tính bí mật không sửa được máy tính đã nhiễm mã độc của người dùng. Nó cũng không bảo vệ được trước mọi người có khả năng tiếp cận vật lý máy chủ: năm 2025, các nhà nghiên cứu cho thấy một thiết bị gắn vào bus bộ nhớ, làm từ linh kiện giá dưới một nghìn đô la, cho phép lấy ra khóa chứng thực trong các giải pháp của Intel và AMD, và qua đó làm giả chứng thực cả trong điện toán bảo vệ tính bí mật của NVIDIA; còn các nhà sản xuất bộ xử lý coi những cuộc tấn công như vậy là nằm ngoài phạm vi bảo vệ của họ.[^teefail] Ngoài ra vẫn còn sự phụ thuộc vào nhà sản xuất phần cứng, vào tính đúng đắn của mật mã, của mã ứng dụng và của quy trình cập nhật. Nhà cung cấp có thể từ chối phục vụ ngay cả khi không đọc được nội dung. Vì vậy, mô hình nguy cơ cần phân biệt việc xem nội dung, việc suy luận từ siêu dữ liệu, việc thay đổi cách hệ thống hoạt động và việc làm gián đoạn dịch vụ, và với mỗi phương án phải chỉ ra ai cần trung thực để việc bảo vệ có hiệu lực.

Chừng nào chúng tôi còn dùng trung tâm dữ liệu của người khác, nhà cung cấp có quyền tiếp cận vật lý phần cứng và chúng tôi không thể kiểm tra điều đó; chúng tôi nêu rõ điều này ở mỗi phương án. Với phần cứng của riêng mình (bước 3–4 ở mục 8.2), chúng tôi muốn làm cho việc tiếp cận này trở nên thấy được thông qua:

- danh mục thiết bị;
- kiểm soát ra vào;
- niêm phong có hoa văn ngẫu nhiên và cảm biến mở vỏ máy;
- nhật ký công việc;
- camera của những người quan sát độc lập, với hình ảnh cho thấy giá trị hiện tại từ một bộ phát số ngẫu nhiên công khai, được ký bằng khóa của máy;
- và về lâu dài, một phòng máy chủ mà ai cũng có thể xem.

Bảo trì và thay linh kiện được thực hiện theo những quy trình công khai, có báo trước. Giám sát vật lý thấy được làm giảm rủi ro và cho phép phát hiện nhiều sự kiện, nhưng không chứng minh được toàn bộ lịch sử của máy hay việc không có can thiệp trước khi giao hàng, và những cuộc tấn công tương tự như cuộc tấn công mô tả ở trên có thể dẫn đến việc làm giả bằng chứng chứng thực. Vì thế, sau khi vỏ máy bị mở, linh kiện được thay, máy khởi động lại ngoài kế hoạch hoặc có sự kiện đáng ngờ khác, chúng tôi ngừng xử lý nội dung riêng tư trên máy đó. Chúng tôi thay khóa phiên và khóa ứng dụng, nhưng chứng thực mới tự nó không khôi phục lòng tin nếu nghi vấn liên quan đến chính nền tảng của chứng thực phần cứng; các điều kiện và bằng chứng để cho phép máy hoạt động trở lại được mô tả từ trước. Khóa mã hóa dữ liệu người dùng có cơ chế bảo vệ và khôi phục riêng, nên quy trình này không lấy đi thành quả riêng tư của mọi người.

### 2.1. Thiết bị riêng và máy chủ tùy chọn

Nơi lưu trữ chính cho các cuộc trò chuyện, tệp và ký ức riêng tư cần là thiết bị của người dùng, trong các vùng chứa được mã hóa, tức là những tập dữ liệu mà nội dung chỉ đọc được bằng khóa phù hợp. Đây là cách tiếp cận local-first: dữ liệu được lưu trước hết trên thiết bị, còn máy chủ có thể hỗ trợ sao lưu và đồng bộ.[^local-first] Tài liệu đã lưu cần vẫn truy cập được cả sau khi người dùng ngừng sử dụng dịch vụ của quỹ; còn các tác vụ cần mô hình từ xa phụ thuộc vào việc dịch vụ tính toán đã chọn có sẵn hay không. Vùng chứa ấy mang tên OmniArca; cách các công cụ hằng ngày sẽ hoạt động trên nó được mô tả ở mục 6.3.

Việc lưu tùy chọn trên những máy chủ được chọn phục vụ cho sao lưu và đồng bộ thay đổi giữa các thiết bị. Chúng tôi mã hóa nội dung trên thiết bị trước khi gửi, để bên vận hành lưu giữ bản sao chỉ nhận được bản mã, không có khóa để đọc nó. Người dùng chọn nhà cung cấp lưu trữ và các thiết bị được quyền đọc. Chúng tôi hạn chế riêng việc tiết lộ siêu dữ liệu, như thời gian và kích thước của bản sao được truyền.

### 2.2. Khóa và khôi phục truy cập

Khóa của các vùng chứa riêng tư nằm dưới sự kiểm soát của người dùng. Quy trình khôi phục nói rõ quyền truy cập sẽ được khôi phục nhờ thiết bị thứ hai, nhờ khóa khôi phục đã được cất giữ hay nhờ một cơ chế khác do người dùng có ý thức lựa chọn, và cơ chế đó cho ai khả năng đọc dữ liệu. Việc khôi phục tài khoản ở bên vận hành không mở khóa nội dung của vùng chứa. Mất tất cả các bản sao của khóa và mọi khả năng khôi phục có thể đồng nghĩa với mất dữ liệu vĩnh viễn; vì thế chúng tôi kiểm tra lựa chọn cơ chế bằng thử nghiệm khôi phục dữ liệu và mô tả nó trong một hướng dẫn dễ hiểu.

Chúng tôi đang cân nhắc vài cách khôi phục có thể kết hợp với nhau: thiết bị thứ hai đã có quyền truy cập; khóa khôi phục được ghi trên giấy hoặc lưu trong trình quản lý mật khẩu; khóa phần cứng; chia khóa cho vài người tin cậy, chẳng hạn bất kỳ hai trong ba người có thể cùng nhau khôi phục quyền truy cập, nhưng không ai một mình đọc được dữ liệu. Quỹ không giữ khóa hay bất kỳ phần nào của khóa, nên không thể thay người dùng khôi phục quyền truy cập hay giao dữ liệu của họ cho người khác.

Lúc đầu, chúng tôi khuyến nghị dùng thiết bị thứ hai và khóa ghi trên giấy; chia khóa cho những người tin cậy là tùy chọn cho ai muốn.

### 2.3. Các phương án bảo vệ

Chúng tôi muốn so sánh năm phương án làm việc, vì mỗi phương án bảo vệ khỏi điều khác:

| Phương án | Xử lý diễn ra ở đâu | Cần đánh giá gì |
| --- | --- | --- |
| Mô hình cục bộ trên thiết bị không nối mạng | Trên thiết bị người dùng | Tình trạng thiết bị, truy cập vật lý, phương tiện lưu trữ và bản sao dữ liệu |
| Mô hình cục bộ trên thiết bị nối mạng | Cục bộ, và khi có tích hợp thì cả trong các dịch vụ đã chọn | Quyền ứng dụng, cập nhật, lưu lượng mạng và phạm vi dữ liệu được chuyển cho các tích hợp |
| Xử lý trong môi trường bảo vệ tính bí mật trên máy chủ | Trong môi trường từ xa có cấu hình được xác nhận bằng chứng thực | Kiểm chứng môi trường, truy cập của quản trị viên và truy cập vật lý phần cứng, bảo vệ truyền tải và xử lý, siêu dữ liệu và khóa |
| API bảo vệ tính bí mật của nhà cung cấp ngoài | Trong môi trường bảo vệ tính bí mật của nhà cung cấp, có cấu hình được cho là sẽ được chứng thực xác nhận | Khóa kết nối có được gắn với chứng thực không, chứng thực có bao gồm bộ xử lý và card đồ họa không, có thể gắn một yêu cầu cụ thể với một máy cụ thể không, ai có quyền tiếp cận vật lý phần cứng, việc lưu trữ dữ liệu và thẩm quyền tài phán; cho đến khi tự kiểm chứng, chúng tôi coi tính bí mật là tuyên bố của nhà cung cấp |
| API ngoài của nhà cung cấp mô hình | Tại nhà cung cấp ngoài | Điều kiện của nhà cung cấp, quyền truy cập nội dung, lưu trữ và thẩm quyền tài phán; chúng tôi không áp dụng các lời hứa về vận hành bảo vệ tính bí mật cho phương án này |

Việc kiểm tra máy chủ một cách độc lập cần một ứng dụng được cài đặt. Trên trình duyệt, mã dùng để kiểm tra máy chủ lần nào cũng do chính bên vận hành cung cấp, vì thế chúng tôi đánh dấu cách này là được bảo vệ yếu hơn.

Thiết bị nối mạng có thể có nhiều điểm tấn công hơn một môi trường máy chủ tách biệt, nên bản thân vị trí tính toán không quyết định mức an toàn. Không phương án nào được gắn nhãn “quyền riêng tư đầy đủ” trước khi cấu hình cụ thể được kiểm tra. Trong mỗi cuộc trò chuyện, người dùng thấy mình đang làm việc ở phương án nào, và việc đổi phương án cần quyết định có ý thức của họ. Khóa API của chính người dùng phục vụ việc tính phí truy cập API bên ngoài, nhưng không bảo đảm tính bí mật trước nhà cung cấp. Phương án này không phải phương án mặc định của Suveria riêng tư; trước khi gửi nội dung, chúng tôi cho thấy nhà cung cấp có thể dùng nội dung đó để huấn luyện mô hình hay không và lưu giữ nó trong bao lâu.

Chúng tôi cũng phân tích một hướng chưa có trong bảng này: bầy máy tin cậy. Khi đó, mô hình sẽ chạy trên phần cứng của vài người quen biết và tin tưởng nhau, ví dụ gia đình, bạn bè hay một cộng đồng nhỏ, và mỗi người sẽ chia sẻ một phần năng lực tính toán của máy tính mình. Quyền riêng tư của phương án này dựa trên lòng tin vào những người ấy chứ không dựa trên kỹ thuật, vì máy tính của họ thấy được nội dung đang được xử lý, và chúng tôi muốn mô tả nó đúng như vậy. Đây là một ý tưởng mà chúng tôi mới đang phân tích, nhưng là một trong những con đường chúng tôi muốn khảo sát.

Một máy chủ an toàn không bảo vệ được văn bản bị đọc từ một điện thoại đã bị chiếm quyền, và một điện thoại an toàn hơn cũng không sửa được máy chủ; vì thế chúng tôi thiết kế ứng dụng cùng với việc bảo vệ thiết bị. Chúng tôi muốn ứng dụng Suveria chạy không cần dịch vụ Google, chẳng hạn trên GrapheneOS, có cả ngoài cửa hàng Google Play, với các bản phát hành được dựng có thể tái lập: bất kỳ ai cũng có thể tự dựng ứng dụng từ mã nguồn đã công bố và kiểm tra rằng mình nhận được tệp giống hệt tệp mà mình cài đặt. Chúng tôi cũng dự kiến biện pháp ngay trong ứng dụng: chặn chụp màn hình, chế độ bàn phím không học văn bản nhập, loại dữ liệu riêng khỏi bản sao trên đám mây, ẩn nội dung thông báo và khóa ứng dụng. Trên trang quỹ, chúng tôi sẽ soạn hướng dẫn bảo vệ thiết bị riêng ở ba mức: từ thiết lập cơ bản và cập nhật, qua việc cô lập công việc và các khóa mật mã ở mức mạnh hơn, đến các cấu hình đã được kiểm tra cho những người có yêu cầu cao nhất, như Qubes OS trên máy tính có phần sụn mở. Việc dùng Suveria không đòi hỏi phải mua thiết bị được nêu tên, và tên một hệ điều hành không phải là chứng nhận cho toàn bộ thiết bị.

Trong mỗi cuộc trò chuyện, chúng tôi sẽ hiển thị phiếu bảo vệ (*Charta Tutelae*): danh sách các yếu tố mà quyền riêng tư của cuộc trò chuyện đó phụ thuộc vào, mỗi yếu tố ở một trong ba trạng thái:

- **Đã được chúng tôi kiểm tra:** chúng tôi đã tự kiểm chứng, kèm ngày, phiên bản và mô tả cách chúng tôi làm việc đó.
- **Do nhà cung cấp tuyên bố:** nhà cung cấp khẳng định như vậy, còn chúng tôi chưa kiểm tra.
- **Không được bảo vệ:** phương án này không bảo vệ điều ấy, ví dụ thời gian và độ dài thông điệp mà nhà cung cấp mạng thấy được, việc nhà cung cấp có quyền tiếp cận vật lý phần cứng, hay thẩm quyền tài phán của nơi đặt máy chủ.

Trạng thái “đã được chúng tôi kiểm tra” có ngày kiểm tra gần nhất và có thời hạn: nếu sau một khoảng thời gian định trước không được kiểm tra lại, nó trở về trạng thái “được tuyên bố”. Chúng tôi sẽ hiển thị riêng những lần đổ vỡ lòng tin đã biết, ví dụ sự cố ở nhà cung cấp hoặc thay đổi cấu hình chưa được xác nhận. Phiếu này giống nhau cho mọi người và không phụ thuộc vào giá; phương án có dù chỉ một yếu tố chỉ được tuyên bố thì không được mang tên “quyền riêng tư đầy đủ”. Bảng ở đầu chương 2 và bảng phương án trong mục này mô tả các phương án nói chung, còn phiếu sẽ cho thấy trạng thái của chính cuộc trò chuyện này.

## 3. Đường từ thiết bị đến mô hình

Suveria được dự kiến gồm vài phần:

- ứng dụng trên thiết bị người dùng;
- OmniPortal, tức phần hệ thống của chúng tôi tính phí các yêu cầu và bảo đảm không vượt hạn mức chi tiêu;
- môi trường bảo vệ tính bí mật chứa mô hình, của riêng chúng tôi hoặc tại nhà cung cấp;
- nơi lưu các bản sao đã được mã hóa;
- một trung gian tùy chọn giúp che địa chỉ của người dùng.

OmniPortal được dự kiến chạy trong một máy bảo vệ tính bí mật. Trước khi thí điểm, chúng tôi sẽ hiển thị trong ứng dụng điểm mà tại đó việc mã hóa do thiết bị người dùng kiểm soát kết thúc, và OmniPortal có thấy nội dung hay không; nếu có, thì OmniPortal chỉ thấy nội dung bên trong môi trường bảo vệ tính bí mật.

Lưu trữ mã hóa và xử lý bảo vệ tính bí mật cần những biện pháp bảo vệ riêng biệt. Mô hình chạy trên máy chủ cần nội dung ở dạng đọc được trong môi trường tính toán được bảo vệ để thực hiện nhiệm vụ; chỉ riêng việc mã hóa bản sao tệp không bảo vệ được giai đoạn này.[^apple-pcc] Ứng dụng chỉ cung cấp phạm vi được chọn cho công việc cụ thể ấy, mà không trao khóa của toàn bộ vùng chứa riêng tư. Mô tả phiên chỉ ra nội dung trở nên sẵn sàng cho tính toán ở đâu, điều gì hạn chế khả năng bên vận hành xem nội dung và điều gì xảy ra với dữ liệu sau khi kết quả được trả về.

Diễn tiến phiên được đề xuất:

1. Ứng dụng tải mô tả của bản phát hành đã được phê duyệt và kiểm tra chứng thực, tức là xác nhận bằng mật mã về những thuộc tính nhất định của môi trường đang chạy.
2. Ứng dụng kiểm tra xem phần cứng, trạng thái bảo vệ và số đo phần mềm có phù hợp với chính sách công khai hay không. Khóa của bên nhận dữ liệu phải được gắn với xác nhận này.
3. Sau khi kiểm tra thành công, ứng dụng thiết lập kết nối mã hóa với môi trường đã được phê duyệt. Nếu có sai lệch, việc gửi dữ liệu bị dừng lại; chuyển sang phương án khác cần lựa chọn có ý thức của người dùng.
4. Môi trường xử lý yêu cầu với quyền truy cập mạng và công cụ bị giới hạn, trả kết quả và xóa dữ liệu làm việc theo chính sách đã công bố.
5. Việc lưu cuộc trò chuyện hoặc ký ức chỉ diễn ra trong phạm vi do người dùng chọn.

Chứng thực giúp xác định cái gì đã được chạy, nhưng tự nó không chứng minh rằng mã đó an toàn. Cần có việc rà soát mã, quá trình dựng phần mềm có thể tái lập từ mã nguồn (mô tả ở mục 2.3), sổ các phiên bản đã phê duyệt và khả năng kiểm tra độc lập. Kiến trúc Apple Private Cloud Compute là tham chiếu cho chúng tôi về cách gắn việc bảo vệ với tính minh bạch trong phát hành phần mềm; đó không phải là chứng nhận cho bản thiết kế của chúng tôi.[^apple-pcc]

Chúng tôi muốn bảo vệ các bản phát hành sao cho lòng tin không phụ thuộc vào một người duy nhất hay chỉ vào quỹ:

- mỗi bản phát hành phải dựng lại được một cách có thể tái lập từ mã nguồn, và ít nhất hai bên độc lập ngoài quỹ tái tạo nó và công khai xác nhận rằng dấu vân tay số trùng khớp; cho đến khi tìm được những bên như vậy, chúng tôi đánh dấu bản phát hành là chưa được bên thứ ba xác nhận;
- dấu vân tay số của các bản phát hành đã phê duyệt được ghi vào một sổ công khai chỉ cho phép ghi thêm, và các trạng thái kế tiếp của sổ được những nhân chứng độc lập xác nhận;
- phiên bản mới được đưa lên máy chủ sau khi được vài người phê duyệt, trong đó có ít nhất một người ngoài ban điều hành;
- khóa cần thiết để xử lý dữ liệu chỉ được trao cho môi trường đã vượt qua chứng thực.

Chúng tôi thiết kế phương án bảo vệ đầy đủ cho các ứng dụng được cài đặt, với bản phát hành đã ký và kiểm tra được, cơ chế chống quay lại phiên bản lỗi và lưu trữ khóa an toàn, vì trên trình duyệt, mã kiểm tra máy chủ lần nào cũng do bên vận hành cung cấp. Phiên bản trình duyệt mô tả rõ mức bảo vệ thấp hơn của mình. Quá trình dựng có thể tái lập cho phép so sánh bản phát hành với mã nguồn, nhưng việc đánh giá bản thân mã và cấu hình vẫn dựa vào rà soát, kiểm toán và tiền thưởng cho lỗi được báo, và mỗi sự cố đều được ghi vào sổ công khai.

Để hạn chế việc lộ địa chỉ người dùng, có thể nghiên cứu cơ chế trung gian dựa trên Oblivious HTTP, giúp tách hiểu biết về người gửi khỏi hiểu biết về nội dung yêu cầu theo một mô hình tin cậy nhất định.[^ohttp] Khả năng các trung gian thông đồng với nhau, việc tương quan lưu lượng và chi tiết triển khai vẫn cần được đánh giá; vì thế chúng tôi không mô tả riêng việc dùng giao thức này là ẩn danh đầy đủ.

Mã hóa và điện toán bảo vệ tính bí mật không che giấu độ dài và nhịp của các gói mang câu trả lời. Các nghiên cứu năm 2024–2025 cho thấy người quan sát mạng có thể từ đó tái dựng chủ đề, và đôi khi cả nội dung của cuộc trò chuyện.[^weiss-keylogging][^whisper-leak] Vì thế, ở chế độ bảo vệ tính bí mật, chúng tôi muốn gửi câu trả lời trong các khung có kích thước cố định và theo nhịp cố định, không dùng chung bộ nhớ đệm yêu cầu giữa các người dùng và tắt giải mã suy đoán. Những biện pháp này làm tăng độ trễ và giảm thông lượng một phần; chúng tôi sẽ tính điều đó vào chi phí.

Chúng tôi cũng bảo vệ hạ tầng bằng cách hạn chế khả năng hành động của từng phần trong hệ thống: giới hạn tài nguyên, cô lập nhiệm vụ và mặc định chặn các kết nối đi ra từ nút đang xử lý cuộc trò chuyện. Cơ chế chặn này cần là một phần của phần mềm có dấu vân tay số hiển thị trong chứng thực: nếu nó bị thay đổi thì dấu vân tay số cũng thay đổi, và ứng dụng sẽ từ chối kết nối. Chúng tôi coi các quy tắc mạng của nhà cung cấp là lớp thứ hai, chứ không phải là bảo đảm. Các hành động bên ngoài được phép đi qua một lớp công cụ riêng, với quyền do người dùng xác định. Trước khi triển khai, chúng tôi sẽ kiểm tra hiệu quả của những ranh giới này, cách phát hiện sự cố và phạm vi siêu dữ liệu tối thiểu cần thiết. Mục tiêu là bảo đảm an toàn cho tài nguyên chung trong khi vẫn giữ bí mật nội dung các cuộc trò chuyện.

Chúng tôi đặc biệt thận trọng khi người dùng kết nối những nguồn chứa thông điệp từ người khác, ví dụ hộp thư. Thông điệp của người khác có thể chứa lệnh ẩn nhằm khiến mô hình tiết lộ ký ức riêng tư. Vì thế chúng tôi tách nội dung từ bên ngoài khỏi lệnh của người dùng: khi sắp xếp những nội dung đó, trợ lý không được tự gửi thông điệp, mở địa chỉ mạng hay thay đổi Bộ Nguyên tắc Cá nhân khi chưa có xác nhận của con người.

Mọi điều chúng tôi biết về hoạt động của Suveria thì bất kỳ ai cũng có thể biết. Khi khởi động dịch vụ, chúng tôi sẽ công bố danh mục tất cả các loại dữ liệu mà chúng tôi thu thập về hoạt động của dịch vụ, kèm mục đích và thời gian lưu giữ, còn bản thân dữ liệu sẽ được cung cấp ở dạng tổng hợp: lượng token sử dụng, các mô hình được dùng, mức tải của máy, thời gian chờ trong hàng đợi, sự cố và chi phí. Mọi người thấy chúng ở cùng một nơi mà chúng tôi thấy. Trước khi công bố các bảng thống kê, chúng tôi kiểm tra xem từ đó có thể nhận ra hành vi của một người cụ thể hay không: chúng tôi xác định kích thước nhóm tối thiểu, độ trễ công bố và những dữ liệu bị lược bỏ. Chúng tôi không thu thập dữ liệu ngoài danh mục; nếu hóa ra không phải vậy, chúng tôi coi đó là sự cố nghiêm trọng và mô tả nó công khai.

## 4. Hạn chế lạm dụng không xem nội dung riêng

Chúng tôi áp dụng việc bảo vệ phẩm giá cả với những người có thể chịu hậu quả từ việc sử dụng công cụ của chúng tôi. Chúng tôi muốn ngăn chặn lạm dụng mà không đọc các cuộc trò chuyện riêng tư: thông qua những nguyên tắc mà chính trợ lý tuân theo, giới hạn quyền của công cụ và của kết nối mạng, giới hạn tài nguyên và biện pháp chống việc tạo tài khoản hàng loạt. Chúng tôi không tạo lối truy cập ẩn vào nội dung riêng tư, vì những lối như vậy sẽ làm suy yếu việc bảo vệ của tất cả mọi người.

Sẽ có thể tạo tài khoản theo vài cách, từ hoàn toàn riêng tư (khóa trên thiết bị của chính mình, không cần địa chỉ e-mail) đến thuận tiện (đăng nhập qua nhà cung cấp bên ngoài). Trước khi người dùng chọn, với mỗi cách chúng tôi sẽ cho thấy ai ngoài quỹ biết việc tài khoản được tạo và thấy những dữ liệu gì, cũng như điều gì xảy ra nếu nhà cung cấp ấy biến mất. Cách tạo tài khoản không ảnh hưởng đến quyền của người tham gia; quyền biểu quyết trong OmniForum là một xác nhận riêng được thêm vào tài khoản.

Chúng tôi đánh giá quyền riêng tư và việc hạn chế lạm dụng một cách riêng biệt. Chúng tôi thiết kế Suveria sao cho quỹ không có dữ liệu mà quỹ có thể giao nộp về một người cụ thể: nội dung được mã hóa bằng khóa của người dùng, dữ liệu về hoạt động của dịch vụ chỉ được thu trong phạm vi công khai mô tả ở chương 3, còn dữ liệu cá nhân được hạn chế ở mức tối thiểu mà pháp luật đòi hỏi cho thanh toán và kế toán; phạm vi đó cũng được chúng tôi công bố. Nếu ai đó yêu cầu chúng tôi cung cấp dữ liệu của một người cụ thể, chúng tôi muốn có thể trung thực trả lời rằng ngoài mức tối thiểu được mô tả công khai ấy, chúng tôi không có dữ liệu đó. Với mỗi biện pháp chống lạm dụng, chúng tôi sẽ mô tả nó cần dữ liệu gì, chúng tôi lưu dữ liệu đó bao lâu, nó ảnh hưởng thế nào đến người tham gia ngay thẳng và có thể phản đối việc chặn nhầm ra sao.

Chúng tôi cũng sẽ mô tả cách tiếp nhận báo cáo từ những người cho rằng mình bị hại, và những gì chúng tôi có thể làm khi đó mà không có quyền truy cập nội dung trò chuyện: ví dụ hạn chế quyền của công cụ hoặc tài nguyên của tài khoản, kiểm tra dữ liệu tính phí và siêu dữ liệu trong phạm vi chúng tôi lưu giữ, hoặc cho người báo cáo biết nơi tìm sự giúp đỡ. Nghĩa vụ pháp lý của bên vận hành một dịch vụ như vậy cần được phân tích riêng trước khi khởi động.

Các biện pháp này là mục tiêu và phương án để thử nghiệm, và không biện pháp nào phát hiện được mọi lạm dụng. Với mỗi biện pháp, chúng tôi sẽ chỉ ra nó ứng phó với những nguy cơ nào, những gì nó không phát hiện được và những gì có thể kiểm tra mà bên vận hành không cần xem các cuộc trò chuyện riêng tư. Kết quả đánh giá này quyết định điều kiện để cung cấp chức năng tương ứng.

Khi cuộc trò chuyện liên quan đến nguy cơ đe dọa tính mạng hoặc sức khỏe, trợ lý được dự kiến cung cấp thông tin về sự giúp đỡ sẵn có, ví dụ số điện thoại khẩn cấp, mà không gửi bất cứ điều gì ra ngoài môi trường riêng tư.

### 4.1. Chỉ dẫn trợ lý công khai và thư viện chung

Hành vi của trợ lý cũng được quyết định bởi chỉ dẫn chính và cách làm việc của nó: cách nó chia nhiệm vụ thành các bước, dùng ký ức và kiểm tra câu trả lời. Trong Suveria, con người phải luôn có thể đọc toàn bộ chỉ dẫn của trợ lý của mình. Hạ tầng chung được dự kiến chỉ cung cấp những mô hình và thiết lập đã vượt qua các thử nghiệm công khai của bộ chuẩn đánh giá; trên mức tối thiểu ấy, chính người dùng chọn phong cách làm việc, từ việc bình thản sắp xếp suy nghĩ đến một cuộc trò chuyện đòi hỏi cao, trong đó trợ lý chỉ ra những lỗ hổng trong lập luận. Chúng tôi muốn duy trì một thư viện mở gồm các chỉ dẫn đã được kiểm tra, được người tham gia cải thiện trong OmniForum và kiểm tra trong bộ chuẩn đánh giá.

## 5. Tính toán trên nhiều card đồ họa

Mô hình ở chương 6 không vừa trên một card đồ họa, nên phải kiểm tra việc bảo vệ cả ở các kết nối giữa các card: bus PCIe nối bộ xử lý với các card, còn NVLink và NVSwitch nối các card với nhau.

Khi mô hình dùng vài card đồ họa, dữ liệu cũng di chuyển giữa các card, nên cần kiểm tra việc bảo vệ cho cả bản thân các card lẫn các kết nối. Chỉ tên card thì chưa đủ để đặt một dịch vụ bảo vệ tính bí mật: cần xác nhận đúng loại máy, bộ xử lý, cấu trúc kết nối, phần sụn, trình điều khiển và phần mềm thời gian chạy, rồi kiểm tra cách chúng hoạt động cùng nhau.[^nvidia-platformy]

Trong chế độ Hopper Protected PCIe được mô tả trong tài liệu PPCIe v2, mạng NVLink và NVSwitch thuộc phần tin cậy của hệ thống, nên mã hóa PCIe không có nghĩa là mọi kết nối giữa các card đều được mã hóa.[^nvidia-ppcie-v2] Tài liệu NVIDIA R595 mô tả cho card Blackwell một chế độ điện toán bảo vệ tính bí mật trên nhiều card, có mã hóa kết nối NVLink và hỗ trợ đến tám card trong một máy ảo bảo vệ tính bí mật.[^nvidia-blackwell] Đó là cơ sở để kiểm tra cấu hình, chứ không phải bằng chứng rằng mọi dịch vụ thuê card B200 đều có chức năng này. Các bản phát hành khác nhau có bảng tương thích khác nhau, nên chúng tôi không ghép cấu hình từ những phiên bản được chọn tùy ý.

Câu hỏi gửi nhà cung cấp gồm:

- chế độ bảo vệ cụ thể và khả năng tự thực hiện chứng thực;
- quyền dùng riêng các tài nguyên cần thiết và khu vực;
- quyền truy cập của quản trị viên và quyền tiếp cận vật lý phần cứng;
- thời gian lưu giữ dữ liệu;
- thời gian cung cấp và toàn bộ chi phí.

Chúng tôi chỉ so sánh lời chào hàng sau khi thử nghiệm với ứng dụng của chính mình. Nhãn thương mại “secure” không thay thế những thông tin này.

## 6. Mô hình, ký ức và công cụ

Nền tảng của bản thiết kế là các mô hình mở mà có thể tự vận hành. Suveria được dự kiến phục vụ con người trên khắp thế giới, bằng chính ngôn ngữ của họ, nên khi chọn mô hình, chúng tôi tính đến chất lượng ở nhiều ngôn ngữ, khả năng hiểu ý định, độ tin cậy, giấy phép, chi phí và khả năng vận hành trong kiến trúc bảo vệ cần thiết. Khi có nhu cầu, bên cạnh mô hình chung, chúng tôi có thể chạy những mô hình xử lý tốt hơn các ngôn ngữ cụ thể. Trọng số mở cho phép một số cách sử dụng, nhưng không quyết định tính mở của dữ liệu và của toàn bộ quá trình tạo ra mô hình.[^osi]

Ứng viên đầu tiên là DeepSeek-V4.1-Flash, một mô hình theo giấy phép MIT, giấy phép cho phép dùng mô hình cả để cung cấp dịch vụ.[^deepseek] Mô hình này lớn nhưng tiết kiệm: nhà sản xuất nêu 552 tỷ tham số của phần chính, tức là các con số được điều chỉnh trong quá trình huấn luyện, cùng bộ nhớ Engram bổ sung với 196 tỷ tham số, còn với mỗi từ tiếp theo chỉ có 8–16 tỷ tham số hoạt động, nên mô hình trả lời nhanh và rẻ (phép tính ở chương 8). Tuy nhiên, tất cả tham số phải vừa trong bộ nhớ của card đồ họa, nên cần ít nhất bốn card hiện đại. Tham số của mô hình này đã được lưu ở dạng tiết kiệm, dùng ít chữ số hơn cho mỗi con số; cách lưu như vậy gọi là lượng tử hóa, nó giảm bộ nhớ cần thiết nhưng có thể làm giảm chất lượng, nên với mỗi phiên bản chúng tôi kiểm tra điều này trên các nhiệm vụ của chính mình. Chúng tôi cũng so sánh nó với những mô hình nhỏ hơn: chúng tôi chỉ chọn mô hình lớn hơn khi nó thực hiện rõ ràng tốt hơn những nhiệm vụ quan trọng đối với con người.

Ứng viên thứ hai là Kimi K3.1 Pro của Moonshot AI, ra mắt ngày 23 tháng 10 năm 2026. Nhà sản xuất mô tả nó là phiên bản được huấn luyện thêm của Kimi K3, với khoảng 3 nghìn tỷ tham số và ngữ cảnh đến một triệu token, và thông báo sẽ công bố toàn bộ trọng số trước ngày 4 tháng 11 năm 2026; giấy phép chưa được công bố.[^kimi-k31] Dữ liệu chi tiết mà chúng tôi dùng để so sánh lấy từ phiếu mô hình của phiên bản tiền nhiệm: Kimi K3 có 2,8 nghìn tỷ tham số, trong đó 104 tỷ hoạt động với mỗi token, và có giấy phép riêng chưa được Open Source Initiative phê duyệt.[^kimi-k3] Trong chỉ số Artificial Analysis phiên bản ngày 28 tháng 10 năm 2026, Kimi K3.1 Pro đạt 46 điểm so với 32 điểm của DeepSeek-V4.1-Flash, nhưng đắt hơn và chậm hơn vài lần.[^aa] Các tệp trọng số của Kimi K3 chiếm khoảng 1,56 TB, và để chạy còn cần thêm bộ nhớ cho ngữ cảnh và tính toán, nên chỉ dựa vào tổng bộ nhớ của các card thì chúng tôi không kết luận được mô hình có chạy hay không. Công thức của bộ máy SGLang mô tả một cấu hình Kimi K3 đã được kiểm tra trên tám card B300; đó chưa phải là thử nghiệm Kimi K3.1 hay cấu hình bảo vệ tính bí mật.[^spheron-kimi][^sglang-k3] Sau khi trọng số được công bố, chúng tôi sẽ kiểm tra kích thước và định dạng của chúng, giấy phép, công thức của các bộ máy, sức chứa trên một cấu hình cụ thể và việc mô hình có sẵn trong các API bảo vệ tính bí mật hay không. Chúng tôi sẽ bổ sung kết quả, kèm ngày, như bản cập nhật đầu tiên của tài liệu này, kể cả khi trọng số không được công bố hoặc điều kiện giấy phép hóa ra không dùng được.

**Cập nhật ngày 9 tháng 11 năm 2026.** Trọng số Kimi K3.1 Pro đã công khai và tải được mà không cần đăng ký; kho lưu trữ của nhà sản xuất được tạo ngày 2 tháng 11 năm 2026.[^kimi-k31-wagi] Trọng số chiếm khoảng 1,56 TB trong 96 tệp. Mô hình được huấn luyện ngay từ đầu ở định dạng tiết kiệm: trọng số các chuyên gia ở định dạng MXFP4, phần còn lại ở BF16. Phiếu mô hình ghi 2,8 nghìn tỷ tham số, trong đó 104 tỷ hoạt động với mỗi token, và ngữ cảnh đến 1.048.576 token; con số “khoảng 3 nghìn tỷ” trước đây là tên lớp mô hình, không phải số lượng. Giấy phép là giấy phép riêng của nhà sản xuất (Kimi K3.1-Pro License). Giấy phép cho phép dùng mô hình cả cho dịch vụ, với hai điều kiện: phải có thỏa thuận riêng với nhà sản xuất khi tổ chức cung cấp quyền truy cập mô hình dưới dạng dịch vụ có doanh thu vượt 20 triệu USD trong 12 tháng, và phải hiển thị tên mô hình trên giao diện khi có hơn 100 triệu người dùng mỗi tháng hoặc doanh thu hơn 20 triệu USD mỗi tháng. Open Source Initiative không phê duyệt giấy phép này. Với quy mô hiện nay của quỹ, không điều kiện nào áp dụng với chúng tôi; đây là cách chúng tôi đọc văn bản, không phải ý kiến pháp lý.[^kimi-k31-licencja] Bộ máy vLLM và SGLang có công thức cho mô hình này; cấu hình nhỏ nhất được mô tả là tám card thế hệ mới nhất (một nút 8 × B300 hoặc hai mô-đun GB300), và hiện chỉ các phiên bản đang phát triển của cả hai bộ máy mới hỗ trợ.[^kimi-k31-silniki] Chưa ai công bố thông lượng của cấu hình như vậy khi vận hành thông thường, nên hôm nay chúng tôi chưa tính được một cấu hình phục vụ được bao nhiêu người. Trong API bảo vệ tính bí mật, ngày 9 tháng 11 chúng tôi tìm thấy mô hình này ở một nhà cung cấp, được đánh dấu là thử nghiệm, giá 4 USD cho mỗi triệu token đầu vào và 20 USD cho mỗi triệu token đầu ra; chúng tôi chưa kiểm tra chứng thực của gói dịch vụ này.[^kimi-k31-poufne] Trong chỉ số Artificial Analysis (phiên bản 5.0.1, truy cập ngày 9 tháng 11), Kimi K3.1 Pro đạt 46 điểm và DeepSeek-V4.1-Flash đạt 33.[^aa-2026-11] Kết luận hôm nay: giấy phép và định dạng trọng số không chặn đường, nhưng mô hình cần ít nhất tám card, còn chi phí và tốc độ ở dạng bảo vệ tính bí mật vẫn phải đo. DeepSeek-V4.1-Flash vẫn là ứng viên thứ nhất.

Chúng tôi thông báo trước về việc thay đổi hay ngừng một mô hình. Lịch sử trò chuyện vẫn ở lại với người dùng: họ có thể chọn mô hình kế nhiệm, xuất dữ liệu hoặc dừng làm việc. Trong cuộc trò chuyện phải thấy được thời điểm đổi mô hình, và việc chuyển ngữ cảnh riêng tư sang mô hình mới cần quyết định của người dùng.

Chúng tôi sẽ công bố đầy đủ các nguyên tắc mà trợ lý dựa vào để trả lời, cùng với mỗi bản phát hành. Bản thân mô hình cũng mang theo các lựa chọn của người tạo ra nó, ví dụ những chủ đề mà nó né tránh; chúng tôi kiểm tra chúng trong bộ chuẩn đánh giá và mô tả chúng khi chọn mô hình.

Ký ức về các cuộc trò chuyện trước được dự kiến hoạt động khi có sự đồng ý của người dùng và có thể được chỉnh sửa một cách minh bạch. Chúng tôi phân biệt phát biểu gốc, bản tóm tắt của mô hình và thông tin đã được người dùng xác nhận. Mỗi mục đều có thể xóa hoặc sửa, có thể xem nguồn gốc của nó và xác định nó được phép dùng trong những nhiệm vụ nào. Trợ lý phân biệt rõ gợi ý của chính nó với lập trường mà con người đã có ý thức nhận là của mình.

Việc thực hiện hành động cần những quyền được trao cho một mục đích và một khoảng thời gian xác định. Nội dung của một trang web hay tài liệu là chất liệu để phân tích, chứ không phải lệnh thay đổi các quyền này. Hành động bên ngoài, chi tiêu, công bố và xóa cần những xác nhận tương xứng và một nhật ký hành động mà người dùng có thể truy cập.

### 6.1. Kính viễn vọng Tư duy và Bộ Nguyên tắc Cá nhân

Ý tưởng Kính viễn vọng Tư duy (*Telescopium Mentis*) hình thành từ cửa sổ Overton, khái niệm mô tả phạm vi những ý tưởng được xã hội coi là chấp nhận được ở một thời điểm nhất định. Với một người, đó là phạm vi những suy nghĩ mà người ấy coi là được phép đối với bản thân ở thời điểm đó. Kính viễn vọng được dự kiến là một cửa sổ như vậy cho một người và chỉ cho riêng người ấy: nó cho phép nhìn thấy bản ghi những suy nghĩ và giá trị của chính mình từ những thời điểm khác nhau, và cách chúng thay đổi theo thời gian.

Kính viễn vọng Tư duy được dự kiến giúp trở lại với lập luận của chính mình: khi ấy tôi biết gì, tôi muốn gì và vì sao tôi đổi ý. Nó cũng có thể giúp đối chiếu những sự kiện do người dùng chọn, thông tin về thế giới và hành động của chính họ với Bộ Nguyên tắc Cá nhân của họ, tức tập hợp các nguyên tắc và giá trị mà họ tự viết ra và nhận là của mình. Việc đối chiếu liên quan đến tình huống mà người dùng tự mô tả hoặc chỉ ra; chính họ xác định chất liệu và phạm vi. Mô hình chỉ ra các mối liên hệ có thể có, kèm nguồn của nguyên tắc được viện dẫn và mô tả sự kiện, đồng thời phân biệt thông tin đã xác nhận với diễn giải và với những điều chưa chắc chắn. Diễn giải được đề xuất có thể được sửa hoặc bác bỏ, còn những lập trường trước đây được đánh giá có tính đến thời điểm và bối cảnh của chúng.

Sự căng thẳng được nhận ra có thể liên quan đến chính nguyên tắc, đến xung đột giá trị, điều kiện xung quanh, giới hạn của con người hoặc một diễn giải chưa đúng của mô hình. Con người có thể giữ lý tưởng và chấp nhận sự thiếu nhất quán hiện tại, làm rõ niềm tin của mình, cân nhắc thay đổi hành động hoặc môi trường, hoặc để câu hỏi ngỏ. Bộ Nguyên tắc được dự kiến giúp hiểu những lựa chọn của chính mình: chúng tôi không tạo ra điểm số đạo đức hay bảng xếp hạng công khai về tính nhất quán. Sự suy ngẫm riêng tư vẫn là riêng tư, và việc ghi lại nó không có nghĩa là công bố hay bỏ phiếu.

Chúng tôi sẽ bắt đầu thận trọng. Trong phiên bản đầu tiên, Kính viễn vọng Tư duy chỉ làm việc với một tình huống do người dùng tự chỉ ra, ví dụ một quyết định mà họ muốn trở lại; nó không theo dõi cuộc sống của họ liên tục. Người dùng quyết định mức độ thường xuyên sử dụng, những ghi chép và ký ức nào được cung cấp và khi nào xóa chúng. Trong thử nghiệm này, chúng tôi kiểm tra xem các mối liên hệ được hiển thị có dễ hiểu không, có đem lại cảm giác làm chủ lựa chọn của chính mình không, và công cụ có gây áp lực phải liên tục tự giải trình hay không. Chúng tôi cũng coi là kết quả tốt khi ai đó, sau khi suy ngẫm, chấp nhận rằng mình không phải lúc nào cũng hành động đúng với nguyên tắc của mình, hoặc để vấn đề ngỏ: công cụ được dự kiến giúp hiểu bản thân, chứ không ép phải đưa ra kết luận.

### 6.2. Định dạng mở, di chuyển và phối hợp công cụ

Chúng tôi muốn phát triển Suveria thành một hàng hóa công cộng số, với mã nguồn và tài liệu mở; tham chiếu là tiêu chuẩn Digital Public Goods Alliance.[^dpga] Định dạng chuyển dữ liệu có mô tả công khai, số phiên bản và quy tắc giữ nguyên thông tin khi đổi phiên bản. Trước hết chúng tôi dùng các tiêu chuẩn mở hiện có, và ghi tài liệu cho những phần mở rộng cần thiết.

Bản xuất dữ liệu gồm các bản gốc được chọn, lịch sử, nguồn và các mối liên hệ, cùng sự phân biệt giữa lời của người dùng, phần do mô hình biên soạn và ý nghĩa đã được tác giả xác nhận, cũng như cấu trúc của Bộ Nguyên tắc Cá nhân. Gói đã tải về có thể đọc được mà không cần tài khoản Suveria còn hoạt động, sau khi được người có quyền giải mã.

API, tức những cách giao tiếp giữa các chương trình đã được ghi thành tài liệu, được dự kiến cho phép làm việc với tài liệu trong các công cụ khác, kể cả những công cụ do người dùng tự xây dựng. Người dùng chọn phạm vi dữ liệu và các hành động được phép, và có thể thu hồi quyền của tích hợp. Việc thu hồi quyền chặn truy cập tiếp theo; còn số phận của những bản sao đã được chuyển trước đó cũng phụ thuộc vào bên nhận.

Không gian riêng tư cũng có thể phục vụ công việc cho các dự án chung. Người dùng chọn những tài liệu muốn giao để nghiệm thu hoặc công bố, và công cụ giúp loại bỏ ngay trên thiết bị các khóa truy cập, mật khẩu, dữ liệu cá nhân và thông tin về lỗ hổng chưa được vá. Việc sử dụng tài nguyên do mình tự trả tiền không đòi hỏi phải tiết lộ các cuộc trò chuyện trong quá trình làm việc. Với nhiệm vụ được tài trợ từ tài nguyên chung của quỹ, phạm vi bản ghi công khai, việc chọn bút danh và việc chuẩn bị tài liệu được [quy tắc các xưởng làm việc của quỹ](whitepaper-zasady-fundacji.md) xác định trước (chương 11.1). Từ những suy nghĩ trong Suveria, người dùng cũng có thể có ý thức chọn ra một câu hỏi hoặc một luận điểm và công bố nó trong OmniForum; bước này, được tuyên ngôn mô tả là Nghi lễ Ignis (*Caerimonia Ignis*), luôn cần một quyết định riêng.

### 6.3. OmniArca và công cụ bổ sung

Vùng chứa riêng ở mục 2.1 mang tên OmniArca (*arca* trong tiếng Latinh nghĩa là cái rương, kho báu). OmniArca thuộc về con người và nằm trên thiết bị của họ: nó chứa bản ghi và khóa của họ, còn sao lưu, đồng bộ và xuất dữ liệu là những việc OmniArca thực hiện. Nó giống chiếc giỏ riêng khi đi chợ: mọi thứ thuộc về một người đều ở bên người đó, còn dịch vụ chỉ nhận để làm việc những gì người đó chủ động đưa cho nó, và chỉ trong thời gian thực hiện nhiệm vụ.

Trên OmniArca sẽ có các công cụ bổ sung, tức những công cụ hằng ngày làm việc với dữ liệu của nó trên thiết bị của chính người đó, chẳng hạn hộp ghi suy nghĩ, danh sách việc cần làm, kế hoạch trong ngày hay hóa đơn mua hàng. Chúng tôi muốn công cụ bổ sung hoạt động được cả khi không có mô hình và không có kết nối mạng, để bản ghi của nó ở lại trong OmniArca theo định dạng đã được mô tả và đi cùng OmniArca khi xuất dữ liệu (mục 6.2). Mỗi người sẽ tự chọn dùng những công cụ bổ sung nào.

Trong cách sắp xếp này, trò chuyện với trí tuệ số là dịch vụ đầu tiên mà OmniArca sử dụng: mô hình chỉ nhận phạm vi được chọn cho câu hỏi hiện tại (chương 3). Từ sự phân chia này mà có thứ tự công việc: trước hết là OmniArca với khóa, bản sao lưu và xuất dữ liệu, sau đó mới đến công cụ bổ sung.

Tình trạng ngày 15 tháng 11 năm 2026: bản thiết kế đang thử nghiệm cục bộ (chương 9). Nguyên mẫu có vùng chứa mã hóa, bốn công cụ bổ sung trong một chương trình và chức năng xuất ra một tệp mã hóa duy nhất; một người đang dùng nó, trên tài liệu thử nghiệm, với chương trình giả thay cho mô hình, tức một chương trình gửi lại văn bản cố định. Hiện chưa thể chọn hay cài đặt riêng từng công cụ bổ sung; việc chúng sẽ được chấp nhận ra sao và ai sẽ được viết chúng vẫn là câu hỏi mở.

## 7. Quy mô: từ 30 người đến toàn nhân loại

Bản thân số tài khoản không xác định hạ tầng cần thiết. Điều quan trọng là mức độ hoạt động, độ dài của câu hỏi và câu trả lời, số phiên đồng thời, thời gian chờ có thể chấp nhận và chi phí của công cụ. Ví dụ dưới đây là một mô hình tải dùng cho thử nghiệm, chứ không phải dự báo nhu cầu hay lời chào hàng.

Giả định: mỗi người trong N người đều hoạt động hằng ngày và gửi 20 yêu cầu mỗi ngày, một yêu cầu trung bình gồm 1.500 token đầu vào và 600 token đầu ra, và một tháng có 30 ngày. Token là đơn vị văn bản mà mô hình xử lý; độ dài của nó phụ thuộc vào ngôn ngữ. Với tải thực tế, cần tính thêm ngữ cảnh dài hơn, việc xử lý tài liệu, token suy luận và các lượt gọi phụ trợ.

| Người hoạt động | Yêu cầu mỗi tháng | Đầu vào mỗi tháng | Đầu ra mỗi tháng | Sinh trung bình cả ngày | Đỉnh theo giờ trong kịch bản toàn cầu, khoảng 1,51 × trung bình |
| --- | ---: | ---: | ---: | ---: | ---: |
| 30 | 18.000 | 27 triệu token | 10,8 triệu token | 4,2 token/s | 6,3 token/s |
| 100 | 60.000 | 90 triệu | 36 triệu | 13,9 token/s | 20,9 token/s |
| 1.000 | 600.000 | 900 triệu | 360 triệu | 138,9 token/s | 209 token/s |
| 100 nghìn | 60 triệu | 90 tỷ | 36 tỷ | 13.889 token/s | 20.921 token/s |
| 1 triệu | 600 triệu | 900 tỷ | 360 tỷ | 138.889 token/s | 209.208 token/s |
| 1 tỷ | 600 tỷ | 900 nghìn tỷ | 360 nghìn tỷ | 138,9 triệu token/s | 209,2 triệu token/s |
| 10 tỷ | 6 nghìn tỷ | 9 triệu tỷ | 3,6 triệu tỷ | 1,39 tỷ token/s | 2,09 tỷ token/s |

Chúng tôi dự kiến Suveria là một dịch vụ toàn cầu, có sẵn bằng nhiều ngôn ngữ. Chúng tôi chưa biết người tham gia sẽ phân bố giữa các múi giờ ra sao, nên so sánh hai kịch bản mà phép đo sẽ kiểm chứng. Trong kịch bản toàn cầu, chúng tôi giả định tỷ trọng của các khu vực tỷ lệ với số người dùng internet theo ITU năm 2025, và cùng một hình dạng ngày giả định ở mỗi múi giờ: đỉnh vào buổi tối và ban đêm yên tĩnh.[^itu] Các múi giờ phần nào lấp đầy chỗ trũng lưu lượng của nhau, nên đỉnh theo giờ vào khoảng 1,51 × mức trung bình, còn lưu lượng thấp nhất vào khoảng 0,49 ×. Trong kịch bản tập trung ở một khu vực, ví dụ châu Âu, đỉnh vào khoảng 1,87 × mức trung bình, còn ban đêm gần như không có lưu lượng. Phân bố như vậy cũng có thể xảy ra ở quy mô lớn; nó có nghĩa là máy riêng được sử dụng kém hiệu quả hơn và phải dùng API bảo vệ tính bí mật thường xuyên hơn, hoặc phải chờ lâu hơn vào giờ cao điểm. Cả hai giá trị đều xuất phát từ giả định của chúng tôi, chứ không phải từ quan sát những người tham gia trong tương lai. Những đợt tăng ngắn trong vòng một giờ được dự kiến san bằng nhờ một hàng đợi ngắn có hiển thị thời gian chờ, còn lưu lượng vượt quá sức chứa của máy riêng có thể được API bảo vệ tính bí mật tiếp nhận; trong thí điểm, chúng tôi sẽ đo thời gian chờ, kể cả phân vị thứ 95 và 99, cùng với giới hạn của hàng đợi và cách hệ thống xử lý khi hàng đợi đầy. Thử nghiệm tải cũng sẽ bao gồm tình huống người mới đột ngột đổ vào, ví dụ gấp năm lần lưu lượng trung bình. Đây là tổng thông lượng đầu ra; nó không thay thế việc đo độ trễ của một cuộc trò chuyện đơn lẻ hay chi phí xử lý đầu vào. Thử nghiệm cần tái hiện phân bố các phiên, ngữ cảnh dài, sự cố và hàng đợi, chứ không chỉ một câu hỏi thuận tiện.

Hệ số đỉnh so sánh giờ có tải cao nhất với mức trung bình. Hệ số này lấy từ một mô hình ngày được chia thành 24 giờ: chúng tôi dịch cùng một hình dạng ngày qua tám khu vực và cộng lại theo tỷ trọng giả định. Đây là một kịch bản tính toán; nó không tính thời gian chờ của từng câu hỏi đơn lẻ.

Để thấy phép tính này trông thế nào ở quy mô thế giới, hãy làm một thí nghiệm tư duy. Nếu mỗi người trong 10 tỷ người dùng Suveria theo hồ sơ giả định, thì vào giờ cao điểm sẽ cần khoảng 2,1 tỷ token đầu ra mỗi giây. Với hiệu năng đã đo được cho DeepSeek-V4.1-Flash, khoảng 930 token mỗi giây trên mỗi card B200, con số đó tương ứng với khoảng 2,25 triệu card, và với khoảng 1,75 kW cho mỗi card tính cả máy chủ (giả định của chúng tôi, chưa đo), là khoảng 4 GW công suất. Với một tỷ người, con số là khoảng 225 nghìn card và 0,4 GW; với một triệu người, khoảng 225 card. Để so sánh, đầu năm 2026, Epoch AI ước tính rằng năng lực tính toán dành cho trí tuệ số đã lắp đặt trên thế giới vượt quá 15 triệu card tương đương H100 và cần hơn 10 GW công suất.[^epoch] Đây là một sự giản lược: hồ sơ giả định khá nhẹ, trong khi công việc cường độ cao, các mô hình lớn hơn và hình ảnh cần nhiều hơn gấp nhiều lần, còn phần cứng và mô hình thì thay đổi nhanh. Tuy vậy, nó cho thấy bậc độ lớn: sự trợ giúp hằng ngày của trí tuệ số ở mức này cho mỗi con người sẽ cần công suất nhỏ hơn công suất đang vận hành trên thế giới ngày nay. Đây là phép tính giản lược, chứ không phải bằng chứng rằng hạ tầng như vậy sẽ sẵn sàng cho mục đích này.

## 8. Chi phí và phép tính có ngày tháng

Chi phí hằng tháng cho một suất đặt trước cố định, ở mức xấp xỉ đầu tiên, có thể viết như sau: số card × giá mỗi giờ-card × số giờ được trả tiền, cộng thêm bộ nhớ, ổ đĩa, truyền dữ liệu, bảo vệ, giám sát, vận hành, thanh toán và thuế. Cần kiểm tra xem lời chào hàng đã bao gồm những khoản nào. Khi chạy suốt ngày đêm, một tháng có từ 672 đến 744 giờ; 730 giờ là mức xấp xỉ trung bình.

Trong phép tính, chúng tôi so sánh năm phương án chi phí: mô hình cục bộ, bản chạy riêng trên phần cứng thuê, bản chạy riêng trong môi trường điện toán bảo vệ tính bí mật với mức bảo vệ do nhà cung cấp tuyên bố và cần kiểm tra, API bảo vệ tính bí mật của nhà cung cấp bên ngoài và API bên ngoài thông thường. Các phương án chi phí tương ứng với các phương án bảo vệ ở mục 2.3; việc thuê máy không có tính bí mật chỉ được đưa ra làm điểm tham chiếu về giá, chứ không phải là một phương án của Suveria. Chúng tôi chưa định giá mô hình cục bộ, vì chi phí phụ thuộc vào thiết bị của người dùng. Chúng tôi so sánh cùng một mức chất lượng, khả dụng và bảo vệ. Ngưỡng hiệu quả chi phí là toàn bộ chi phí dịch vụ chia cho mức sử dụng thực tế, chứ không phải chi phí card chia cho số tài khoản đã đăng ký. API bên ngoài giúp thử nghiệm nhu cầu của người dùng, nhưng nhà cung cấp của nó có nguyên tắc riêng về truy cập dữ liệu, nên chúng tôi không áp lời hứa về vận hành bảo vệ tính bí mật cho nó.

### 8.1. Phép tính có ngày tháng: tình trạng ngày 29 tháng 10 năm 2026

Tuyên ngôn đặt ra giả thuyết rằng ngay cả với một số lượng người tham gia thường xuyên tương đối nhỏ, hạ tầng chung đã có thể đem lại nhiều năng lực tính toán và trí tuệ số hơn trên mỗi đô la so với các dịch vụ đóng, với việc bảo vệ quyền riêng tư dựa trên những biện pháp kiểm tra được. Dưới đây là phép tính cho giả thuyết đó theo giá ngày 29 tháng 10 năm 2026. Giả định: hồ sơ sử dụng ở chương 7 (20 yêu cầu mỗi ngày, mỗi yêu cầu 600 token đầu ra) và kịch bản toàn cầu (đỉnh theo giờ khoảng 1,51 × mức trung bình), giá chưa gồm thuế, 730 giờ mỗi tháng để quy đổi giá thuê. Số người trên một máy là số người tham gia mà máy phục vụ được vào giờ cao điểm: thông lượng đầu ra mỗi giây × 86.400 / (20 × 600 × hệ số đỉnh). Số người cho phép cũng sẽ được xác định bởi thời gian chờ trả lời đo được. Trong ngoặc là kịch bản tập trung ở châu Âu (hệ số khoảng 1,87). Với DeepSeek-V4.1-Flash, chúng tôi dùng phép đo của nhà cung cấp Lambda trên bốn card B200: khoảng 3.714 token đầu ra mỗi giây với 64 yêu cầu đồng thời.[^lambda-v41] Phép đo này được thực hiện với giải mã suy đoán, kỹ thuật mà chúng tôi không muốn dùng ở chế độ bảo vệ tính bí mật (chương 3). Theo ước tính tháng 9 của chúng tôi, khi đó thông lượng có thể thấp hơn đến khoảng 30%, làm chi phí cho mỗi người tăng theo tỷ lệ tương tự. Chưa có phép đo mô hình này trên card H200 và B300; chúng tôi giả định rằng mỗi bộ card chứa một bản mô hình (8 × H200 hoặc một nửa máy 8 × B300) đạt hiệu năng của bốn card B200. Đây là giả định lạc quan: H200 thuộc thế hệ cũ hơn, chế độ bảo vệ tính bí mật có thể làm chậm công việc, và phép đo của Lambda dùng các yêu cầu dài hơn so với hồ sơ của chúng tôi. Vì thế chúng tôi cũng đưa ra phương án thận trọng với một nửa thông lượng đó.

Trọng số của mô hình chiếm khoảng 511 GB, còn bộ máy vLLM khuyến nghị khoảng 614 GB bộ nhớ card. Bốn card H200 (564 GB) là không đủ, nên một bản mô hình trên H200 cần tám card. Vào ngày 29.10, công thức của nhà phát triển bộ máy cho cấu hình này vẫn đang được kiểm chứng, và trên card H200, kết nối giữa các card (NVLink) không được mã hóa bằng phần cứng, khác với B200 và B300.

| Phương án | Tính bí mật | Chi phí tháng | Người trên máy | Chi phí chỉ tính toán mỗi người |
| --- | --- | ---: | ---: | ---: |
| API DeepSeek | không có, nhà cung cấp thấy nội dung | theo sử dụng | không áp dụng cho một máy riêng lẻ; giới hạn và tính khả dụng của nhà cung cấp | 0,35–0,70 USD |
| API bảo vệ tính bí mật với DeepSeek-V4.1-Flash (Confidential AI, Tinfoil, Phala) | nhà cung cấp tuyên bố, cần kiểm tra | theo sử dụng | không áp dụng cho một máy riêng lẻ; giới hạn và tính khả dụng của nhà cung cấp | 0,70–1,25 USD |
| API Kimi K3.1 Pro (Moonshot) | không có | theo sử dụng | không áp dụng cho một máy riêng lẻ; giới hạn và tính khả dụng của nhà cung cấp | 5,40 USD |
| API bảo vệ tính bí mật với Kimi K3 (Phala, NEAR AI) | nhà cung cấp tuyên bố, cần kiểm tra | theo sử dụng | không áp dụng cho một máy riêng lẻ; giới hạn và tính khả dụng của nhà cung cấp | 8,10–8,91 USD |
| Máy bảo vệ tính bí mật thuê 8 × H200 (Phala), DeepSeek, một bản mô hình | chứng thực bộ xử lý và card, cần kiểm tra | 23.506 USD với cam kết 180 ngày, 32.266 USD theo yêu cầu | khoảng 17.750 (14.300), giả định sức chứa | 1,32–1,82 USD (1,64–2,25) |
| Như trên, phương án thận trọng: nửa thông lượng | chứng thực bộ xử lý và card, cần kiểm tra | như trên | khoảng 8.900 (7.150), giả định sức chứa | 2,65–3,64 USD (3,29–4,51) |
| Máy bảo vệ tính bí mật thuê 8 × B300 (Phala), Kimi K3 | chứng thực bộ xử lý và card, cần kiểm tra | 45.552–47.888 USD | khoảng 4.800–7.600 (3.900–6.200), giả định sức chứa | khoảng 6–10 USD (7,4–12,4) |
| 4 × B200 không có tính bí mật được xác nhận (Lambda), DeepSeek | chưa được xác nhận | 19.827 USD | khoảng 17.750 (14.300) | 1,12 USD (1,38) |
| 8 × B200 không có tính bí mật được xác nhận (Lambda), DeepSeek, hai bản, mỗi bản bốn card | chưa được xác nhận | 39.070 USD | khoảng 35.500 (28.700), giả định về hiệu năng của hai bản | 1,10 USD (1,36) |

Nguồn của các con số: giá API lấy từ bảng giá của DeepSeek, Moonshot, Confidential AI, Tinfoil, Phala và NEAR AI;[^deepseek-cennik][^cai][^tinfoil][^phala-api][^near] giá máy bảo vệ tính bí mật lấy từ bảng giá của Phala;[^phala-gpu] giá thuê B200 ở Lambda là 6,79 USD mỗi giờ-card với cấu hình bốn card và 6,69 USD với cấu hình tám card.[^lambda-cennik] Chúng tôi lấy sức chứa của Kimi từ các phép đo của bên thứ ba cho Kimi K3 trên tám card B300, cho kết quả khoảng 1.000–1.600 token đầu ra mỗi giây.[^spheron-kimi] Các khoản theo tháng khi có cam kết không có nghĩa là trả tiền hằng tháng: Phala yêu cầu trả trước cho toàn bộ thời hạn, không hoàn tiền nếu dừng sớm, nên 180 ngày máy 8 × H200 có nghĩa là 139.104 USD tiền mặt khi đặt hàng, và 180 ngày máy 8 × B300 là 269.568 USD.[^phala-gpu]

Điều rút ra:

- Với hồ sơ giả định, giá của các API có tính bí mật được tuyên bố vào khoảng 0,70–1,25 USD mỗi người mỗi tháng, từ mức tương đương API thông thường đến khoảng 3,6 lần chi phí của nó, tùy nhà cung cấp và thời điểm sử dụng; Confidential AI tuyên bố mức giá thấp nhất; chúng tôi đã kiểm tra chứng thực của họ trong phạm vi được mô tả ở nhật ký kết quả (chương 9), còn các giả định khác của lời chào hàng ấy thì chúng tôi vẫn phải kiểm tra. API bảo vệ tính bí mật cho năng lực linh hoạt mà không cần vận hành máy riêng, dù nó có giới hạn, hàng đợi và sự cố của riêng nó. Một máy bảo vệ tính bí mật thuê cho DeepSeek, có quy mô được tính theo giờ cao điểm, trong kịch bản toàn cầu hoạt động trung bình ở khoảng hai phần ba sức chứa và tốn khoảng 1,32 USD mỗi người, tức là gần bằng API bảo vệ tính bí mật đắt hơn và cao hơn loại rẻ nhất. Trong mô hình theo giờ của chúng tôi, nút riêng đầu tiên, với phần tải dư được chuyển sang API bảo vệ tính bí mật giá 1,25 USD mỗi người, xuất hiện tại điểm đã kiểm tra là khoảng 20 nghìn người hoạt động; đây là kết quả của các giả định đã chọn, chứ không phải ngưỡng chính xác, và với API bảo vệ tính bí mật rẻ hơn thì thuê máy ở quy mô này không hiệu quả về chi phí.
- Hiện nay, việc thuê theo giờ cả một máy bảo vệ tính bí mật không đem lại sự linh hoạt cho đỉnh buổi tối: Phala yêu cầu thuê ít nhất một ngày (8 × H200) hoặc một tháng (8 × B300), Confidential AI yêu cầu ba tháng cho 8 × B300 với giá 60 USD mỗi giờ, còn VoltageGPU, nơi tính tiền 8 × H200 theo từng giây với giá 64,62 USD mỗi giờ, không có bằng chứng chứng thực đã công bố bao gồm cấu hình này hay các bộ chuyển mạch NVSwitch.[^cai][^voltage] Ngoài ra còn có thời gian cấp máy và tải trọng số.
- Với Kimi, phép tính phụ thuộc vào phép đo: API bảo vệ tính bí mật tốn khoảng 8–9 USD mỗi người, còn máy riêng 8 × B300 khi được dùng hết sức chứa tốn khoảng 6 USD theo ước tính sức chứa cao hơn và khoảng 9,5 USD theo ước tính thấp hơn. Máy riêng rẻ hơn API bảo vệ tính bí mật nếu một máy phục vụ được hơn khoảng 5.100–5.600 người hoạt động dùng mô hình này; với ước tính sức chứa thấp hơn (khoảng 4.800 người) thì điều đó không đạt được.

Mua máy chủ riêng: một máy chủ Supermicro hoàn chỉnh với tám card B300 có giá khoảng 663 nghìn USD vào tháng 9 năm 2026.[^supermicro] Chúng tôi ước tính chi phí hằng tháng của việc mua như vậy như sau:

| Khoản | Số tiền tháng |
| --- | ---: |
| Khấu hao máy chủ trong năm năm | khoảng 11 nghìn USD |
| Khấu hao máy chủ trong bốn năm | khoảng 13,8 nghìn USD |
| Thuê chỗ đặt máy chủ | khoảng 1,9–3 nghìn USD |
| Mạng, linh kiện và bảo trì (ước tính) | khoảng 1,5 nghìn USD |
| Tổng | khoảng 14–18 nghìn USD |

Một máy chủ như vậy có thể chứa hai bản DeepSeek, phục vụ khoảng 35 nghìn người trong kịch bản toàn cầu (khoảng 28 nghìn trong kịch bản châu Âu), với khoảng 0,41–0,52 USD mỗi người. Theo các giả định này, việc mua máy trở nên rẻ hơn API bảo vệ tính bí mật giá 1,11–1,25 USD từ khoảng 12–17 nghìn người hoạt động, và rẻ hơn mức giá thấp nhất được tuyên bố (0,70 USD) từ khoảng 21–26 nghìn người. Phép tính chưa bao gồm toàn bộ chi phí duy trì và đo lường cấu hình này; việc mua còn đòi hỏi tiền mặt trả trước, người trực suốt ngày đêm và nhu cầu ổn định trong nhiều năm, và khi đó chính quỹ là bên có quyền tiếp cận vật lý phần cứng (chương 2). Đây là ước tính của chúng tôi, không phải lời chào hàng.

- Hiện nay, các máy bảo vệ tính bí mật có nhiều card được cung cấp công khai ở Mỹ. Trong Liên minh châu Âu, chúng tôi tìm thấy các máy bảo vệ tính bí mật chỉ có một card H100,[^azure-ncc] không đủ chỗ cho bản đầy đủ của DeepSeek hay Kimi. Privatemode (Edgeless Systems, Đức) cũng cung cấp API bảo vệ tính bí mật với máy chủ ở Liên minh châu Âu, nhưng có ít lựa chọn mô hình hơn.[^privatemode] Đây cũng là tuyên bố của nhà cung cấp, cần kiểm tra.
- Một danh mục độc lập chuyên kiểm tra các API bảo vệ tính bí mật, trong lần quan sát ngày 29 tháng 10 năm 2026 lúc 14:00 UTC, không xác nhận được việc kiểm chứng đầy đủ cho bất kỳ tuyến nào trong 95 tuyến được kiểm tra; thường thiếu nhất là bằng chứng về danh tính của chương trình đang chạy, về nguồn gốc của mã và về việc gắn yêu cầu với máy.[^katalog] Đây là kết quả dựa trên các bằng chứng sẵn có, chứ không phải bằng chứng rằng các dịch vụ này làm lộ nội dung. Cho đến khi tự kiểm chứng, chúng tôi coi tính bí mật của các dịch vụ này là tuyên bố của nhà cung cấp.
- Phép tính ở trên bao gồm phần tính toán. Môi trường riêng (OmniPortal, ký ức, tệp) trong một hoặc hai máy bảo vệ tính bí mật có bốn bộ xử lý ảo và 8 GB bộ nhớ có giá ở Phala khoảng 168 USD mỗi tháng cho mỗi máy, còn ổ đĩa được tính riêng, khoảng 10 USD cho mỗi 100 GB.[^phala-cvm] Kích thước như vậy có đủ hay không, chúng tôi sẽ kiểm tra trong thí điểm. Với 170–340 USD mỗi tháng, chi phí này là khoảng 6–11 USD mỗi người khi có 30 người, và vài chục xu khi có 1.000 người. Phép tính không bao gồm công sức của con người, rà soát an toàn, thanh toán hay khoản dự phòng cho sự cố.
- Các gói thuê bao phổ biến có giá khoảng 20 USD mỗi tháng, còn trò chuyện với DeepSeek thì miễn phí.[^abonamenty] Các gói giá 100–200 USD, khi làm việc cường độ cao với tác tử, đem lại giá trị tương đương hàng nghìn đô la theo giá API niêm yết;[^semianalysis] chúng tôi không cạnh tranh về giá với những gói như vậy. Chúng tôi đề xuất việc tính phí theo mức sử dụng thực tế, kèm quyền riêng tư có thể kiểm tra được.

Tình trạng của giả thuyết trong tuyên ngôn vào ngày 29 tháng 10 năm 2026: phép tính đưa chúng tôi đến gần giả thuyết, nhưng chưa xác nhận nó. Việc xử lý có tính bí mật được tuyên bố và có chứng thực đã có trong các bảng giá công khai, và với hồ sơ sử dụng giả định có giá khoảng 0,70–1,25 USD mỗi người mỗi tháng, nên một nhóm nhỏ có thể bắt đầu từ đó với mức phí chỉ đủ bù chi phí, còn theo giả định của chúng tôi, hạ tầng riêng có thể trở nên rẻ hơn khi có từ hơn mười nghìn đến vài chục nghìn người hoạt động. Ba điều sẽ quyết định, và chúng tôi sẽ kiểm tra chúng trong các thử nghiệm ở chương 9: tính bí mật của các dịch vụ này có vượt qua được kiểm chứng độc lập hay không, chất lượng của các mô hình sẵn có có đủ cho những nhiệm vụ mà mọi người tìm đến Suveria hay không, và hồ sơ lưu lượng thực tế là gì. Chúng tôi cập nhật phép tính mỗi khi giá thay đổi đáng kể và sau mỗi thử nghiệm, đồng thời giữ lại các phiên bản trước.

### 8.2. Các bước hạ tầng và phiếu quyết định

Chúng tôi phát triển hạ tầng theo từng bước, mỗi bước tự nó đem lại giá trị cho người tham gia, mà không bắt buộc phải chuyển sang bước tiếp theo: đầu tiên là API bảo vệ tính bí mật và môi trường riêng trong các máy bảo vệ tính bí mật (nếu huy động đủ tiền trước khi khởi động, chúng tôi có thể bắt đầu ngay từ bước tiếp theo), sau đó là thuê máy bảo vệ tính bí mật riêng, tiếp đến là mua thiết bị và đặt nó trong một phòng máy chủ bên ngoài, và trong tương lai xa, nếu điều đó chứng tỏ được ưu thế, là một tòa nhà riêng. Mỗi bước tiếp theo phải được biện minh bằng dữ liệu đã đo: toàn bộ chi phí dịch vụ, lưu lượng thực tế, thời gian trả lời vào giờ cao điểm, khả năng duy trì các biện pháp bảo vệ và xử lý sự cố, còn khi mua thiết bị thì cả nguồn tài chính cho sửa chữa, thay thế thiết bị và những người sẽ nhận trách nhiệm. Việc thuê máy riêng cũng có thể hợp lý khi mô hình cần dùng không có trong API bảo vệ tính bí mật hoặc khi chúng tôi muốn kiểm soát đầy đủ những gì đang chạy.

Mỗi lần chuyển bước được mô tả bằng một phiếu quyết định: chúng tôi được gì, toàn bộ chi phí, rủi ro, điều kiện bắt đầu và rút lui, cách chuyển dữ liệu và khóa, cũng như sự phù hợp với [quy tắc dự phòng và khởi động trụ cột tiếp](whitepaper-zasady-fundacji.md) (chương 8 sách trắng nguyên tắc quỹ). Chúng tôi chỉ cho phép kết hợp máy riêng với API bảo vệ tính bí mật cho các đỉnh lưu lượng khi mỗi con đường đều có mức bảo vệ đã được chấp nhận; việc chuyển sang phương án yếu hơn cần một quyết định riêng, có ý thức của người dùng. Chúng tôi dự kiến thực hiện phép đo đầu tiên trên một card bảo vệ tính bí mật với một mô hình nhỏ hơn, và phép đo tiếp theo trên một máy đủ chứa toàn bộ mô hình.

Chúng tôi điều chỉnh năng lực theo lưu lượng, mà không định quy mô toàn bộ theo đỉnh cao nhất. Chúng tôi thiết kế một hàng đợi ngắn có hiển thị thời gian chờ; thời gian chờ thực tế, giới hạn của hàng đợi và cách hệ thống xử lý khi hàng đợi đầy sẽ được chúng tôi đo trong thí điểm. Năng lực linh hoạt cho những đỉnh kéo dài trước hết do API bảo vệ tính bí mật cung cấp, với điều kiện nó giữ được mức bảo vệ đã được chấp nhận, sự đồng ý và giới hạn chi tiêu của người dùng; khi không có con đường như vậy, chúng tôi thông báo trung thực về việc phải chờ hoặc dịch vụ không khả dụng. Thuê theo giờ là hợp lý cho những mô hình không có trong API bảo vệ tính bí mật hoặc đắt hơn rõ rệt ở đó, và chỉ ở những nơi nhà cung cấp thực sự cho phép khởi động và giải phóng máy bảo vệ tính bí mật nhanh chóng. Chúng tôi muốn dùng năng lực rảnh của máy riêng trong những giờ yên tĩnh cho các nhiệm vụ của quỹ, ví dụ các bản phân tích cho OmniForum; giá trị của năng lực đó tính theo giá API không phải là khoản thu vào ngân sách, nên những nhiệm vụ như vậy có mục tiêu và ngân sách riêng. Sau thí điểm đầu tiên, chúng tôi muốn thử hai chế độ: “Trò chuyện” cho công việc thường ngày với trợ lý và “Không vội” cho những nhiệm vụ có thể chờ, ví dụ dịch một tài liệu. Ở chế độ “Không vội”, chúng tôi hiển thị khoảng thời gian bắt đầu dự kiến, ước tính chi phí, ngân sách tối đa, khả năng hủy và chỉ trả tiền cho phần việc đã làm, cùng thông tin về bảo vệ giống như ở chế độ kia. Giá thấp hơn cho loại công việc này chỉ có thể có khi nó xuất phát từ một phương pháp chia chi phí công khai, không tính hai lần chi phí cố định.

### 8.3. Đo sử dụng không có nội dung trò chuyện

Để tính phí theo mức sử dụng thực tế, chúng tôi đo những tài nguyên cần thiết để thực hiện nhiệm vụ và mô tả rõ phần đóng góp vào chi phí cố định. Bộ đếm tính phí chỉ giới hạn ở những dữ liệu cần thiết để kiểm tra chi phí, và nội dung trò chuyện không cần thiết để lập hóa đơn. Trong các thử nghiệm, chúng tôi sẽ kiểm tra độ chính xác của phép đo, cách người dùng kiểm soát nó, phạm vi siêu dữ liệu bị lộ và cách dịch vụ hoạt động khi đạt giới hạn chi tiêu. Nguyên tắc về hóa đơn, làm tròn, trả trước và hoàn tiền được [sách trắng nguyên tắc quỹ](whitepaper-zasady-fundacji.md) mô tả.

Giới hạn chi tiêu do người tham gia đặt được dự kiến hoạt động như một ranh giới, chứ không phải lời cảnh báo sau khi sự việc đã xảy ra. Một số nhà cung cấp chỉ tính phí các yêu cầu đang chạy sau khi chúng hoàn thành, nên hạn mức của họ có thể bị vượt; Tinfoil chẳng hạn mô tả như vậy.[^tinfoil] Vì thế chúng tôi thiết kế cơ chế giữ trước: trước khi gửi yêu cầu, OmniPortal tạm giữ từ số dư mức chi phí tối đa cho phép của yêu cầu đó, có tính đến các yêu cầu khác đang chạy, đồng thời hạn chế số yêu cầu đồng thời và độ dài câu trả lời. Sau khi yêu cầu hoàn thành, chúng tôi tính chi phí thực tế và giải phóng phần đã giữ nhưng không dùng. Đây là yêu cầu cần được xây dựng và kiểm tra, chứ không phải chức năng đang hoạt động.

## 9. Thử nghiệm nghiệm thu và nhật ký kết quả

Trước khi gọi bất kỳ bản phát hành nào là bảo vệ tính bí mật, chúng tôi sẽ ghi lại thành tài liệu ít nhất những điều sau:

- chứng thực đúng;
- từ chối gửi dữ liệu sau mã hay khóa bị tráo;
- cô lập phiên;
- hạn chế của quản trị viên;
- không có nội dung trong nhật ký, bản kết xuất và dữ liệu đo từ xa;
- xử lý bộ nhớ đệm;
- xóa và khôi phục;
- hành vi sau sự cố;
- ranh giới của công cụ;
- chi phí khi chịu tải.

Kết quả bao gồm phiên bản cấu hình và kịch bản mà chúng tôi đã dùng để cố phá vỡ việc bảo vệ.

Chúng tôi muốn mỗi bản phát hành Suveria vượt qua tất cả các cửa kiểm tra bằng chứng của ít nhất một bên kiểm chứng độc lập chuyên về dịch vụ bảo vệ tính bí mật: phần cứng và trạng thái bảo vệ, độ mới của bằng chứng, việc gắn khóa kết nối với môi trường được bảo vệ, danh tính của chương trình đang chạy, nguồn gốc của mã và việc gắn yêu cầu với một máy cụ thể, trong khi vẫn giữ được tính khả dụng. Chúng tôi công bố kết quả kèm ngày quan sát, phiên bản tiêu chí và bằng chứng cho đúng bản phát hành, mô hình và tuyến yêu cầu cụ thể, và mô tả các mối quan hệ của bên kiểm chứng cùng với kết quả. Chúng tôi không hứa một vị trí trong bất kỳ bảng xếp hạng nào. Việc vượt qua kiểm chứng có nghĩa là đạt được mức kiểm soát đã mô tả tại một thời điểm nhất định, với các giới hạn công khai, và không thay thế kiểm toán hay các thử nghiệm của chính chúng tôi.

Khi vận hành phương án bảo vệ tính bí mật của riêng mình, chúng tôi sẽ đăng ký Suveria với mọi danh mục độc lập kiểm tra tính bí mật của việc vận hành mô hình, và cung cấp cho danh mục đó một điểm để kiểm tra chứng thực; ví dụ đầu tiên là confidentialinference.net (tình trạng ngày 31 tháng 10 năm 2026).[^confidentialinference] Chúng tôi không hứa sẽ được ghi vào danh mục, vì việc đó do danh mục quyết định; chúng tôi hứa sẽ đăng ký, trả lời các câu hỏi của danh mục và công bố kết quả kèm ngày, kể cả khi kết quả xấu. Danh mục chỉ kiểm tra những gì nhìn thấy được từ bên ngoài, thường là chứng thực và kênh kết nối; nó không thay thế việc kiểm toán mã, cấu hình hay việc đánh giá các kênh bên.

Các thử nghiệm lưu trữ và di chuyển dữ liệu gồm:

- khôi phục bản sao mã hóa trên một thiết bị khác có quyền, và từ chối cho đọc khi không có đúng khóa;
- mất một thiết bị, khôi phục quyền truy cập bằng phương pháp đã chọn và trình bày rõ ràng hệ quả của việc mất tất cả các khóa;
- đồng bộ những thay đổi diễn ra song song mà không âm thầm ghi đè lên một trong các phiên bản;
- đọc bản xuất trong một công cụ độc lập mà không cần tài khoản ở bên vận hành ban đầu, có so sánh bản gốc, lịch sử, nguồn và các mối liên hệ;
- hạn chế phạm vi của tích hợp và chặn hiệu quả việc truy cập tiếp theo của nó sau khi quyền bị thu hồi.

Các giai đoạn:

1. thử tính dễ dùng trên tài liệu không nhạy cảm;
2. thử kỹ thuật bảo vệ;
3. thí điểm có giới hạn, với điều kiện rõ ràng;
4. tăng dần quy mô.

Trước đợt thí điểm, chúng tôi sẽ xác định và công bố các ngưỡng: thời gian đến khi xuất hiện từ đầu tiên của câu trả lời, chi phí tính toán trên mỗi người theo hồ sơ sử dụng đã đo và chất lượng mô hình theo [sách trắng về tài liệu và bộ chuẩn đánh giá](whitepaper-materialy-i-benchmark.md). Chúng tôi sẽ coi đợt thí điểm là thành công khi đạt cả ba.

Đổi mô hình, phần sụn hay cách đăng nhập vào tài khoản có thể cần xét lại việc đáp ứng tiêu chuẩn; một bản cập nhật không được âm thầm làm suy yếu mức bảo vệ đã thống nhất. Mỗi bản phát hành có một phiếu công khai gồm:

- phạm vi hoạt động;
- bằng chứng thử nghiệm;
- giới hạn đã biết;
- người chịu trách nhiệm;
- chi phí;
- cách báo cáo vấn đề;
- kế hoạch rút lui.

Việc phát hiện một lỗ hổng dẫn đến việc hạn chế mức độ phơi nhiễm, thông báo cho những người bị ảnh hưởng và một bản sửa lỗi có thể kiểm tra được.

Chúng tôi muốn tiến hành các thử nghiệm một cách công khai. Chúng tôi mời những người làm về an toàn, mật mã, hạ tầng và ứng dụng, kể cả những người sáng tạo nội dung giới thiệu công nghệ cho đông đảo công chúng, cùng thiết kế các bài kiểm tra và thử phá vỡ việc bảo vệ trên các tài khoản thử nghiệm tách riêng với dữ liệu bịa. Chúng tôi cũng mời cả những người phê bình. Chúng tôi không trả tiền cho việc quảng bá, và mỗi sự hợp tác đều được đánh dấu theo [sổ ghi nhận lợi ích](whitepaper-zasady-fundacji.md) (chương 7 sách trắng nguyên tắc quỹ). Kết quả, kể cả những kết quả không thành công, đều được ghi vào nhật ký kết quả. Nếu bạn muốn tham gia, hãy viết thư đến [salve@novusignis.org](mailto:salve@novusignis.org?subject=%5BDo%C5%82%C4%85cz%5D%20Pr%C3%B3by%20Suverii) với chủ đề “[Dołącz] Próby Suverii”.

Thử nghiệm quan trọng nhất: một nhóm có quyền của bên vận hành bên ngoài môi trường bảo vệ tính bí mật (OmniPortal, ổ đĩa, mạng, nhật ký) cố đọc các cuộc trò chuyện của những tài khoản thử nghiệm, trong đó có giấu những chuỗi ký tự bí mật. Nếu bất kỳ ai lấy được chúng, kể cả chúng tôi, thì thử nghiệm đó thất bại.

Chúng tôi sẽ cung cấp phiên bản đầu tiên của Suveria cho vài người giúp cấu hình nó. Nếu phiên bản này dùng API bảo vệ tính bí mật, phiếu bảo vệ của nó (mục 2.3) sẽ nói thẳng rằng mô hình chạy tại một nhà cung cấp bên ngoài, rằng chứng thực do nhà cung cấp tuyên bố và chúng tôi chưa kiểm tra nó, và rằng siêu dữ liệu không được bảo vệ. Vì những người đầu tiên này cũng giúp vận hành dịch vụ, kết quả đầu tiên mà chúng tôi công bố sẽ là thử nghiệm quan trọng nhất mô tả ở trên, kèm mô tả những gì bên vận hành đã làm được.

**Nhật ký kết quả.** Tình trạng ngày 29 tháng 10 năm 2026: chúng tôi chưa tiến hành bất kỳ thử nghiệm nào được mô tả ở đây, chưa thuê card đồ họa và chưa chạy mô hình trong Suveria. Chúng tôi ghi thêm vào đây mỗi kết quả tiếp theo, kèm ngày, cấu hình, kịch bản và kết luận, kể cả khi thử nghiệm không thành công.

**Kiểm tra sơ bộ các nhà cung cấp (ngày 2 tháng 11 năm 2026).** Đây không phải là các thử nghiệm mô tả trong chương này: chúng tôi chưa chạy mô hình trong Suveria. Bằng tập lệnh riêng, chúng tôi đã kiểm tra chứng thực của các điểm truy cập công khai của ba nhà cung cấp: Confidential AI (điểm truy cập dùng chung: đạt 18 trên 18 phép kiểm tra, chuỗi chứng nhận dẫn đến Intel, ảnh máy chủ và danh sách chương trình được phép khớp với bản phát hành đã ký; từ danh sách chương trình có thể thấy siêu dữ liệu và nhật ký của điểm truy cập này được gửi đến máy chủ của nhà cung cấp trên đám mây), Tinfoil (bộ định tuyến 7 trên 7, bốn vùng enclave, mỗi vùng 6 trên 6) và Phala (điểm truy cập 17 trên 17; phía sau nó, nguồn gốc trọng số mô hình là “không rõ” trong 76 trên 76 phiên, nên riêng điểm truy cập không chứng minh được mô hình nào đang trả lời). Phạm vi: phép đo chứng thực trong một ngày cụ thể. Phép đo này không chứng minh việc bảo vệ dữ liệu từ đầu đến cuối và không thay thế thử nghiệm có sự tham gia của bên vận hành. Chi tiết: các mục trong hồ sơ OmniActa ngày 2 tháng 11 năm 2026.

**Những thử nghiệm đầu tiên trên nguyên mẫu (ngày 9–10 tháng 11 năm 2026).** Chúng tôi đã thực hiện chín thử nghiệm của chương này trên mã nguồn nguyên mẫu (vùng chứa, trang thử nghiệm và OmniPortal, qua đó chúng tôi kết nối với các mô hình) trên một máy tính, với dữ liệu bịa và không hỏi mô hình. Người rà soát đã tìm thấy trong phiên bản đầu của các thử nghiệm những điểm yếu khiến thử nghiệm có thể đạt dù hệ thống hoạt động sai; sau khi sửa, lượt chạy thứ hai cho 4 thử nghiệm đạt và 5 đạt một phần, không có thử nghiệm nào không đạt. Lượt chạy này không bao gồm thử nghiệm quan trọng nhất, trong đó một nhóm có quyền bên vận hành tìm dữ liệu được giấu. Ngày 10 tháng 11, người sáng lập đã thực hiện cuộc trò chuyện đầu tiên trong Suveria thử nghiệm, tức nguyên mẫu chạy trên máy tính của quỹ, với mô hình tại nhà cung cấp bên ngoài; chúng tôi vẫn chưa thuê card đồ họa. Đây là kết quả của một nguyên mẫu do một người sử dụng, không phải kiểm toán hay bằng chứng về tính bí mật của dịch vụ. Chi tiết và giới hạn của từng thử nghiệm: các mục trong hồ sơ OmniActa ngày 9–12 tháng 11 năm 2026.

**Thử nghiệm “ngôi nhà” với chương trình giả (từ ngày 13 tháng 11 năm 2026, tình trạng ngày 15 tháng 11).** Đây là giai đoạn 1 của chương này, tức thử tính dễ dùng trên tài liệu không nhạy cảm; đây không phải thử nghiệm bảo vệ. Nguyên mẫu là một chương trình cục bộ có trang mở trong trình duyệt trên cùng máy tính: vùng chứa mã hóa, trò chuyện và bốn công cụ hằng ngày (kế hoạch trong ngày, hộp ghi suy nghĩ, việc cần làm, mua sắm kèm hóa đơn). Người sáng lập đã cài nó trên hai máy tính Windows của mình, mỗi máy có vùng chứa riêng, và chủ yếu dùng trên một máy. Thay cho mô hình, người trả lời là chương trình giả, tức một chương trình gửi lại văn bản cố định, nên không có gì rời khỏi máy tính. Khóa nằm trong một tệp trên cùng máy tính, vì vậy chỉ tài liệu thử nghiệm được đưa vào thử nghiệm. Sau ngày đầu tiên, người sáng lập đã gửi khoảng 30 nhận xét; quan trọng nhất: trên màn hình có quá nhiều thứ cùng lúc. Mỗi trạng thái được đưa vào thử nghiệm đều đã được người rà soát, là một mô hình khác, đọc trước, và các bài kiểm tra đều đạt trên Linux và Windows, trong ba trình duyệt. Ngày 15 tháng 11, chức năng xuất dữ liệu được bổ sung: một tệp mã hóa duy nhất theo định dạng mở, chứa mọi thứ chương trình lưu trữ; trong các bài kiểm tra, ba chương trình không do chúng tôi viết đã mở được tệp này. Chúng tôi đã chuẩn bị phiên bản có chức năng xuất dữ liệu để thử nghiệm trên một máy tính của người sáng lập; chưa có kết quả về việc con người sử dụng phiên bản này. Hạn chế đã biết: vùng chứa thử nghiệm chứa được khoảng nửa megabyte nội dung; đến nay mới có một người dùng nguyên mẫu; trạng thái này chưa trải qua thử nghiệm bảo vệ nào của chương này, kể cả thử nghiệm quan trọng nhất. Kết luận hiện nay: nguyên mẫu có thể cài đặt và sử dụng trên một máy tính Windows thông thường, còn các nhận xét từ thử nghiệm chủ yếu liên quan đến thao tác và độ rõ ràng của màn hình. Chi tiết: các mục trong hồ sơ OmniActa ngày 13–15 tháng 11 năm 2026.

Còn cần giải quyết:

- mô hình đầu tiên và mức chất lượng có thể chấp nhận;
- việc kiểm chứng độc lập các API bảo vệ tính bí mật và máy bảo vệ tính bí mật, cũng như khả năng có sẵn của chúng ở những nơi có thẩm quyền tài phán bảo vệ mạnh dữ liệu cá nhân, như Liên minh châu Âu với RODO;
- thời gian trả lời;
- quy tắc về khóa và ký ức;
- phạm vi tối thiểu của dữ liệu tính phí;
- nghĩa vụ pháp lý của bên vận hành đối với các báo cáo lạm dụng;
- cách tài trợ để bảo đảm tính liên tục.

[Sách trắng nguyên tắc quỹ](whitepaper-zasady-fundacji.md) mô tả ngân sách, hóa đơn và trách nhiệm, còn [sách trắng tài liệu và bộ chuẩn đánh giá](whitepaper-materialy-i-benchmark.md) mô tả việc đánh giá hành vi của mô hình.

Quỹ Novus Ignis, Poznań, KRS 0001269575. Trang và tuyên ngôn: novusignis.org. Ý kiến: salve@novusignis.org.

## Chú thích

[^teefail]: [TEE.fail: Breaking Trusted Execution Environments via DDR5 Memory Bus Interposition](https://tee.fail/). Nghiên cứu của Georgia Tech, Purdue University và Synkhronix, công bố 28.10.2025: lấy khóa chứng nhận của Intel TDX và SGX cũng như AMD SEV-SNP bằng cách kết nối vật lý vào bus bộ nhớ DDR5, kéo theo hệ quả cho điện toán bảo vệ tính bí mật của NVIDIA. Cuộc tấn công đòi hỏi quyền tiếp cận vật lý máy chủ; Intel và AMD coi những cuộc tấn công như vậy là nằm ngoài phạm vi bảo vệ. Giới thiệu: [The Hacker News](https://thehackernews.com/2025/10/new-teefail-side-channel-attack.html). Truy cập 28.10.2026.

[^local-first]: [Kleppmann, Wiggins, van Hardenberg và McGranaghan (2019): Local-first software: You own your data, in spite of the cloud](https://www.inkandswitch.com/essay/local-first/). Bài viết chuyên đề. Nguyên tắc lưu bản chính trên thiết bị của người dùng và vai trò hỗ trợ của máy chủ, kể cả việc giữ bản sao được mã hóa.

[^apple-pcc]: [Apple: Private Cloud Compute](https://security.apple.com/blog/private-cloud-compute/). Mô tả kiến trúc. Ví dụ về cách gắn tính bí mật với việc kiểm soát phần mềm và tính minh bạch của hệ thống.

[^ohttp]: [RFC 9458: Oblivious HTTP](https://www.rfc-editor.org/rfc/rfc9458.html). Đặc tả. Tách hiểu biết về người gửi khỏi hiểu biết về yêu cầu theo một mô hình tin cậy nhất định; không phải ẩn danh đầy đủ.

[^weiss-keylogging]: [Weiss, Ayzenshteyn, Amit và Mirsky (2024): What Was Your Prompt? A Remote Keylogging Attack on AI Assistants](https://www.usenix.org/conference/usenixsecurity24/presentation/weiss). Công trình khoa học (USENIX Security 2024; bản thảo arXiv 2403.09751). Từ độ dài của các gói mã hóa trong luồng trả lời, người quan sát mạng tái dựng được chủ đề và một phần nội dung câu trả lời của trợ lý. Truy cập 30.10.2026.

[^whisper-leak]: [McDonald và Bar Or (2025): Whisper Leak: a side-channel attack on Large Language Models](https://arxiv.org/abs/2511.03675) và [giới thiệu của Microsoft (7.11.2025)](https://www.microsoft.com/en-us/security/blog/2025/11/07/whisper-leak-a-novel-side-channel-cyberattack-on-remote-language-models/). Công trình nghiên cứu và mô tả của nhà sản xuất. Từ kích thước và nhịp của các gói trong luồng trả lời được mã hóa có thể nhận ra chủ đề trò chuyện; một số nhà cung cấp đã thêm phần đệm ngẫu nhiên vào gói. Truy cập 30.10.2026.

[^nvidia-platformy]: [NVIDIA: nền tảng hỗ trợ vùng chứa bảo vệ tính bí mật](https://docs.nvidia.com/datacenter/cloud-native/confidential-containers/latest/supported-platforms.html). Tài liệu nhà sản xuất. Yêu cầu đối với toàn bộ cấu hình gồm bộ xử lý, card và phần mềm.

[^nvidia-ppcie-v2]: [NVIDIA: Protected PCIe v2, Introduction](https://docs.nvidia.com/attestation/attestation-client-tools-ppcie-sdk-cpp/latest/ppcie_introduction.html). Tài liệu nhà sản xuất. Trong chế độ PPCIe v2, mạng NVLink và NVSwitch thuộc phần tin cậy của hệ thống; bảo vệ PCIe không có nghĩa là toàn bộ lưu lượng giữa các card được mã hóa.

[^nvidia-blackwell]: [NVIDIA: Trusted Computing Solutions 595](https://docs.nvidia.com/595trd1-trusted-computing-solutions-release-notes.pdf). Tài liệu nhà sản xuất. Chế độ điện toán bảo vệ tính bí mật trên nhiều card Blackwell, kể cả bảo vệ các kết nối giữa chúng; chế độ này đòi hỏi cấu hình tương thích.

[^osi]: [OSI: Open Source AI Definition](https://opensource.org/ai/open-source-ai-definition). Định nghĩa. Riêng trọng số mở không quyết định việc toàn bộ định nghĩa hệ thống mở có được đáp ứng hay không.

[^deepseek]: [DeepSeek-V4.1-Flash: phiếu mô hình](https://huggingface.co/deepseek-ai/DeepSeek-V4.1-Flash). Tài liệu nhà sản xuất. Kiến trúc, giấy phép MIT, khả năng mô hình được tuyên bố; không phải phép đo hiệu năng Suveria.

[^dpga]: [Digital Public Goods Alliance: tiêu chuẩn](https://www.digitalpublicgoods.net/standard). Tiêu chuẩn. Tiêu chí đánh giá hàng hóa công cộng số; đây là hướng thiết kế, không có nghĩa là chúng tôi đã được DPGA công nhận.

[^lambda-cennik]: [Lambda: bảng giá bản chạy](https://lambda.ai/pricing). Bảng giá nhà cung cấp. NVIDIA B200 SXM6 180 GB: 6,79 USD mỗi giờ-card với bản chạy bốn card, 6,69 USD với tám; H100 SXM 80 GB: 3,99 USD; giá theo yêu cầu, chưa thuế, không chế độ bảo vệ tính bí mật. Truy cập 29.10.2026.

[^lambda-v41]: [Lambda: DeepSeek-V4.1-Flash, kết quả đo hiệu năng](https://lambda.ai/inference-models/deepseek-ai/deepseek-v4.1-flash). Phép đo nhà cung cấp. 4 × B200, vLLM, song song tensor 4, giải mã suy đoán, khoảng 8.192 token đầu vào, 1.024 đầu ra mỗi yêu cầu; với 64 yêu cầu đồng thời, tổng 3.713,9 token đầu ra mỗi giây, trung bình 66,8 token mỗi giây mỗi trò chuyện. Không có ngày đo. Truy cập 28.10.2026.

[^azure-ncc]: [Azure: bảng giá máy NCC40ads H100 v5](https://prices.azure.com/api/retail/prices?$filter=armSkuName%20eq%20%27Standard_NCC40ads_H100_v5%27%20and%20priceType%20eq%20%27Consumption%27) và [mô tả dòng máy](https://learn.microsoft.com/en-us/azure/virtual-machines/sizes/gpu-accelerated/nccadsh100v5-series). Bảng giá nhà cung cấp. Máy bảo vệ tính bí mật một card H100 NVL 94 GB; 6,98 USD/giờ (East US 2) đến 8,90 USD (West Europe), Linux, trả theo sử dụng. Truy cập 28.10.2026.

[^deepseek-cennik]: [DeepSeek: bảng giá API (bản tiếng Trung)](https://api-docs.deepseek.com/zh-cn/quick_start/pricing). Bảng giá nhà cung cấp. Mô hình deepseek-flash (V4.1-Flash-1017): đầu vào không trúng bộ nhớ đệm 1 CNY ngoài giờ đỉnh, 2 CNY giờ đỉnh, đầu ra 4 và 8 CNY mỗi triệu token. Đổi sang USD theo [bảng eesel](https://www.eesel.ai/blog/deepseek-v4-1-flash-pricing), nguồn hỗ trợ. Truy cập 28.10.2026.

[^abonamenty]: Giá thuê bao: [ChatGPT Plus](https://help.openai.com/en/articles/6950777-what-is-chatgpt-plus), [Claude Pro](https://claude.com/pricing), [Google AI Pro](https://gemini.google/subscriptions/), [Kimi Plus (bảng geotoolbox)](https://geotoolbox.ai/blog/kimi-pricing); trò chuyện DeepSeek miễn phí ([mô tả](https://en.wikipedia.org/wiki/DeepSeek_(chatbot))). Giá tháng USD, chưa thuế; Kimi Plus 19 USD. Truy cập 28–29.10.2026.

[^kimi-k31]: [Moonshot: ra mắt Kimi K3.1 Pro](https://forum.moonshot.ai/t/kimi-k3-1-pro-has-launched-start-exploring-now/629) và [Kimi: mô tả K3.1 Pro (24.10.2026)](https://www.kimi.com/news/kimi-k3-1-pro). Tài liệu nhà sản xuất. Phiên bản Kimi K3 được huấn luyện thêm, khoảng 3 nghìn tỷ tham số, ngữ cảnh 1 triệu token, nhà sản xuất hẹn công bố trọng số trước ngày 4.11.2026; giấy phép chưa công bố. Giá API theo OpenRouter: 2 / 10 USD mỗi triệu token.

[^kimi-k3]: [Kimi K3: phiếu mô hình](https://huggingface.co/moonshotai/Kimi-K3). Tài liệu nhà sản xuất. 2,8 nghìn tỷ tham số, 104 tỷ hoạt động, ngữ cảnh khoảng 1 triệu, MXFP4, giấy phép Kimi K3 License.

[^spheron-kimi]: [Spheron: triển khai Kimi K3 (19.10.2026)](https://www.spheron.network/blog/deploy-kimi-k3-gpu-cloud/). Hướng dẫn nhà cung cấp. Tệp trọng số 1.560,94 GB, các cấu hình chứa được mô hình. Sức chứa khoảng 1.000–1.600 token mỗi giây trên 8 × B300 theo bảng tổng hợp các phép đo của bên thứ ba ngày 29.10.2026; độ phân tán lớn.

[^aa]: [Artificial Analysis: Kimi K3.1 Pro và DeepSeek V4.1 Flash 1017](https://artificialanalysis.ai/models/comparisons/kimi-k3-1-pro-vs-deepseek-v4-1-flash-1017). So sánh độc lập. Chỉ số v5 ngày 28.10.2026: 46 và 32; tốc độ khoảng 36 và 178 token mỗi giây. Truy cập 29.10.2026.

[^kimi-k31-wagi]: [Moonshot AI: Kimi K3.1 Pro, kho trọng số và phiếu mô hình](https://huggingface.co/moonshotai/Kimi-K3.1-Pro). Tài liệu nhà sản xuất. 96 tệp safetensors, khoảng 1,56 TB; 2,8 nghìn tỷ tham số, 104 tỷ hoạt động, 896 chuyên gia, ngữ cảnh 1.048.576; MXFP4 cho trọng số các chuyên gia. Truy cập 9.11.2026.

[^kimi-k31-licencja]: [Kimi K3.1-Pro License](https://huggingface.co/moonshotai/Kimi-K3.1-Pro/blob/main/LICENSE) và [danh sách giấy phép được Open Source Initiative phê duyệt](https://opensource.org/licenses). Văn bản giấy phép và sổ đăng ký của một tổ chức độc lập. Truy cập 9.11.2026.

[^kimi-k31-silniki]: [vLLM: công thức cho Kimi K3.1 Pro](https://recipes.vllm.ai/moonshotai/Kimi-K3.1-Pro) và [SGLang: công thức cho Kimi K3.1 Pro](https://docs.sglang.io/cookbook/autoregressive/Moonshotai/Kimi-K3.1-Pro). Tài liệu bộ máy. vLLM cần phiên bản 0.34.0, chưa phát hành; “Throughput was not tuned”. Truy cập 9.11.2026.

[^kimi-k31-poufne]: Danh sách mô hình công khai của các nhà cung cấp API bảo vệ tính bí mật, xem ngày 9.11.2026; bảng tổng hợp kèm địa chỉ nằm trong hồ sơ của quỹ. Mô hình ở dạng bảo vệ tính bí mật có ở một nhà cung cấp; ở một nhà cung cấp khác, mô hình có sẵn nhưng không chạy trong môi trường thực thi tin cậy.

[^aa-2026-11]: [Artificial Analysis: Kimi K3.1 Pro](https://artificialanalysis.ai/models/kimi-k3-1-pro) và [DeepSeek V4.1 Flash](https://artificialanalysis.ai/models/deepseek-v4-1-flash-1017). So sánh độc lập. Chỉ số v5.0.1. Truy cập 9.11.2026.

[^tinfoil]: [Tinfoil: bảng giá](https://tinfoil.sh/pricing). Bảng giá nhà cung cấp. DeepSeek-V4.1-Flash 0,65 USD đầu vào, 1,45 USD đầu ra mỗi triệu token; mô tả giới hạn chi tiêu. Truy cập 29.10.2026.

[^phala-api]: [Phala: mô hình bảo vệ tính bí mật](https://phala.com/confidential-ai-models). Bảng giá nhà cung cấp. DeepSeek V4.1 Flash 1017: 0,75 / 1,60 USD; Kimi K3: 3 / 15 USD mỗi triệu token; chứng thực điểm truy cập và xác nhận câu trả lời, theo thông tin của nhà cung cấp. Truy cập 29.10.2026.

[^near]: [NEAR AI: bảng giá](https://near.ai/pricing). Bảng giá nhà cung cấp. Kimi K3: 3,30 / 16,50 USD mỗi triệu token; trên trang chính có giá khác, sự khác biệt này cần được làm rõ. Truy cập 29.10.2026.

[^phala-gpu]: [Phala: card đồ họa bảo vệ tính bí mật](https://phala.com/gpu-tee) và [bảng giá](https://cloud.phala.com/about/pricing). Bảng giá nhà cung cấp. 8 × H200: 44,20 USD/giờ theo yêu cầu, 32,20 USD với cam kết 180 ngày; 8 × B300: 65,60 USD (30 ngày), 62,40 USD (180 ngày); Intel TDX với điện toán bảo vệ tính bí mật NVIDIA; không có máy ở châu Âu. Truy cập 29.10.2026. Khoản cam kết phải trả trước, không hoàn tiền khi dừng sớm.

[^privatemode]: [Privatemode (Edgeless Systems)](https://www.privatemode.ai/). Chào hàng nhà cung cấp. API bảo vệ tính bí mật có máy chủ đặt tại Liên minh châu Âu, chứng thực từ xa; lựa chọn mô hình mở ít hơn nhà cung cấp Mỹ, không công bố giá. Tính bí mật do nhà cung cấp tuyên bố, chúng tôi chưa kiểm tra. Truy cập 30.10.2026.

[^katalog]: [Confidential Inference Directory: phương pháp và quan sát](https://confidentialinference.net/attestation). Danh mục độc lập, được một doanh nghiệp cung cấp dịch vụ suy luận bảo vệ tính bí mật tài trợ. 0 trong 95 tuyến được kiểm chứng từ đầu đến cuối trong lần quan sát ngày 29.10.2026, 14:00:19 UTC.

[^supermicro]: [Supermicro: máy chủ AS-8126GS-NB3RT-01-G2](https://store.supermicro.com/us_en/8u-gpu-gold-series-as-8126gs-nb3rt-01-g2.html) và [GPU Per Hour: giá máy chủ NVIDIA](https://gpuperhour.com/blog/nvidia-gpu-prices). Chào hàng nhà sản xuất, bảng giá. Máy chủ hoàn chỉnh tám B300: 662.845,95 USD (21.09.2026).

[^semianalysis]: [BigGo Finance về phân tích SemiAnalysis (7.10.2026)](https://finance.biggo.com/news/173039423dab79be). Phân tích ngành. Gói 200 USD, khi làm việc cường độ cao, đem lại giá trị khoảng 12 nghìn USD theo giá API niêm yết; đây là ước tính biên lợi nhuận, không phải dữ liệu của công ty.

[^sglang-k3]: [SGLang: công thức cho Kimi K3](https://github.com/sgl-project/sglang/blob/main/docs/cookbook/autoregressive/Moonshotai/Kimi-K3.mdx). Tài liệu bộ máy. Cấu hình Kimi K3 đã được kiểm tra trên 8 × B300; không áp dụng cho Kimi K3.1 hay chế độ bảo vệ tính bí mật.

[^phala-cvm]: [Phala: bảng giá máy bảo vệ tính bí mật](https://phala.com/pricing). Bảng giá nhà cung cấp. tdx.large (4 bộ xử lý ảo, 8 GB bộ nhớ): 0,23 USD/giờ; đĩa 0,000139 USD mỗi GB mỗi giờ. Truy cập 29.10.2026.

[^itu]: [ITU: Facts and Figures 2025, sử dụng internet](https://www.itu.int/itu-d/reports/statistics/2025/10/15/ff25-internet-use). Thống kê quốc tế. Tỷ lệ người dùng internet trong các khu vực thế giới năm 2025 (khoảng 6 tỷ người, 74% dân số); tỷ trọng khu vực trong phép tính của chúng tôi là xấp xỉ: tỷ lệ × dân số khu vực.

[^cai]: [Confidential AI: bảng giá](https://confidential.ai/pricing). Bảng giá nhà cung cấp, giá ngày 26.10.2026. DeepSeek V4.1 Flash: 0,30 USD đầu vào, 0,03 USD đầu vào từ bộ nhớ đệm, 1,20 USD đầu ra mỗi triệu token; máy 8 × B300 60 USD/giờ, tối thiểu ba tháng, cấp trong vài ngày. Chứng thực của điểm truy cập dùng chung đã được chúng tôi kiểm tra bằng tập lệnh riêng ngày 2.11.2026 (phạm vi trong nhật ký kết quả, chương 9); tính bí mật nói chung vẫn là tuyên bố của nhà cung cấp.

[^voltage]: [VoltageGPU: bảng giá](https://voltagegpu.com/pricing) và [phạm vi bằng chứng](https://voltagegpu.com/). Bảng giá, tuyên bố nhà cung cấp. 8 × H200 64,62 USD/giờ, tính từng giây; bằng chứng công bố không gồm chứng thực cấu hình này hay bộ chuyển mạch NVSwitch.

[^epoch]: [The Decoder về dữ liệu Epoch AI (8.01.2026)](https://the-decoder.com/global-ai-compute-hits-15-million-h100-equivalents-epoch-ai-finds/) và [Epoch AI: AI Chip Users](https://epoch.ai/data/ai-chip-users). Bảng tổng hợp của viện nghiên cứu độc lập. Năng lực tính toán đã lắp đặt dành cho trí tuệ số vượt 15 triệu card tương đương NVIDIA H100, với nhu cầu công suất hơn 10 GW. Ước tính, không phải phép đo.

[^confidentialinference]: [confidentialinference.net](https://confidentialinference.net): so sánh các nhà cung cấp vận hành mô hình trong môi trường thực thi tin cậy, kèm các lần kiểm tra chứng thực có ghi ngày; trang được công ty Enclava tài trợ, tại thời điểm truy cập có mười một nhà cung cấp. Truy cập 31.10.2026.
