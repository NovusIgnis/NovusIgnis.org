---
tytul: Đường đi của một thông điệp
opis: Bản đồ đường đi của thông điệp trong Suveria thử nghiệm, từ thiết bị của bạn đến câu trả lời được lưu: nơi cuộc trò chuyện có thể không còn riêng tư, điều chúng tôi đã kiểm tra, điều phải tin theo lời và điều chúng tôi chưa giải quyết
grupa: suveria
kolejnosc: 2.5
menu: Đường đi của thông điệp
---
# Đường đi của một thông điệp

Bản đồ này cho thấy hiện nay một thông điệp trong Suveria thử nghiệm đi qua những nơi nào: từ thiết bị bạn dùng để viết, qua mô hình trả lời, đến khi câu trả lời được lưu. Tại mỗi nơi, chúng tôi liệt kê điều có thể khiến cuộc trò chuyện không còn riêng tư và tình trạng hiện tại của từng vấn đề.

Suveria thử nghiệm là một nguyên mẫu: trang trò chuyện cục bộ có ký ức được mã hóa. Từ ngày 10 tháng 11 năm 2026, nó chạy trên máy tính tác tử của quỹ và chỉ truy cập được từ mạng gia đình. Chỉ một người dùng nó, là người sáng lập, và chỉ cho nội dung không có dữ liệu cá nhân và không có việc cần giữ kín. Đây là thử nghiệm tính dễ dùng, không phải dịch vụ hay phiên bản bảo vệ tính bí mật; hiện không ai ngoài người sáng lập có thể dùng nó. Đường đi đích được mô tả trong trang [Quyền riêng tư và an toàn](suveria-prywatnosc.md) và [sách trắng Suveria, chương 3](../whitepaper-suveria.md#s3). Nhật ký kết quả trong sách trắng ghi tình trạng ngày 29 tháng 10; các thử nghiệm sau đó được mô tả trong [hồ sơ của quỹ](acta.html).

Mỗi vấn đề trên bản đồ ở một trong ba tình trạng:

- {sprawdzone} Chúng tôi đã tự kiểm tra, theo cách chúng tôi nêu. Kết quả áp dụng cho ngày và phiên bản chúng tôi ghi, không phải cho mọi phiên bản sau này, và không thay thế kiểm toán độc lập.
- {na-slowo} Chúng tôi chỉ biết điều này qua tuyên bố: của nhà cung cấp, của nhà sản xuất hoặc của chính chúng tôi. Đó là lòng tin, không phải bằng chứng; hiện chúng tôi chưa thể kiểm tra điều này từ bên ngoài.
- {otwarte} Tại đây cuộc trò chuyện có thể không còn riêng tư, và chúng tôi chưa bảo vệ được điểm này.

Trên bản đồ có hai loại nơi. Ở nơi nội dung thấy được, ai đó hoặc thứ gì đó có thể đọc nó. Ở nơi nội dung được mã hóa, nó đi ở dạng không thể đọc nếu không có khóa.

Tình trạng ngày 12 tháng 11 năm 2026.

{{droga}}

## 1. Thiết bị của bạn

{jawna} Bạn viết thông điệp và đọc câu trả lời ở đây, nên tại đây nội dung thấy được hoàn toàn.

Hiện đây là máy tính của người sáng lập trong mạng gia đình. Ông mở trang trò chuyện trong trình duyệt qua đường hầm, tức kết nối mã hóa với máy tính tác tử.

- {otwarte} Phần mềm độc hại trên thiết bị thấy đúng những gì bạn thấy: văn bản trước khi gửi và câu trả lời trên màn hình. Tiện ích mở rộng trình duyệt được phép đọc mọi trang cũng vậy. Không biện pháp bảo vệ nào ở phía sau trên đường đi khắc phục được điều này, và an toàn của thiết bị vẫn nằm ngoài phạm vi của Suveria.
- {sprawdzone} Trang trò chuyện chỉ hiện dữ liệu sau khi nhập mã bí mật truy cập, tức mật khẩu dài của trang này. Mã bí mật chỉ nằm trong bộ nhớ của thẻ đang mở, không vào địa chỉ, lịch sử hay tệp của trình duyệt. Đã kiểm tra ngày 9 tháng 11 trên trình duyệt Firefox, trước lần dùng đầu tiên.

## 2. Mạng gia đình

{szyfrowana} Thông điệp đi đến máy tính tác tử qua đường hầm mã hóa; trong mạng có thể thấy lúc nào và bao nhiêu dữ liệu được truyền, nhưng không thấy nội dung.

- {sprawdzone} Máy tính tác tử chỉ nhận kết nối mã hóa để làm việc từ xa (SSH) từ mạng gia đình và chỉ khi có khóa, tức một tệp thay cho mật khẩu. Đã kiểm tra khi cài đặt, ngày 7 tháng 11.
- {otwarte} Để làm việc trước màn hình máy tính tác tử, người sáng lập bật truy cập màn hình từ xa trong vài giờ; từ mạng gia đình có thể vào bằng mật khẩu. Khi tính năng này bật, mật khẩu trở thành con đường thứ hai vào máy tính.
- {otwarte} Máy tính tác tử dùng chung mạng gia đình với các thiết bị khác. Nếu ai đó chiếm được một trong số đó, thứ duy nhất ngăn cách họ với máy tính tác tử là tường lửa, tức chương trình trên máy tính này từ chối các kết nối không mong muốn.

## 3. Máy tính tác tử: trang trò chuyện và ký ức

{jawna} Trang trò chuyện chạy ở đây. Nội dung thấy được trong bộ nhớ của chương trình, còn cuộc trò chuyện đã lưu nằm trong vùng chứa được mã hóa.

Máy tính tác tử là máy tính xách tay của quỹ. Trên đó còn có các tác tử làm việc, tức các chương trình có trí tuệ số thực hiện nhiệm vụ của quỹ, mỗi tác tử trên một tài khoản riêng. Vùng chứa là tập dữ liệu được mã hóa, nơi Suveria thử nghiệm giữ ghi chú và cuộc trò chuyện. Chương trình thêm ngày và giờ vào mỗi câu hỏi, nên nhà cung cấp mô hình biết giờ trên máy tính này.

- {sprawdzone} Chỉ những gì cần gửi mới đến mô hình: câu hỏi kèm dòng ngày giờ, các lời trước đó của cùng cuộc trò chuyện và ghi chú do chính bạn đánh dấu. Chúng tôi đã kiểm tra điều này trong [thử nghiệm nghiệm thu](acta.html#z-2026-11-09-proby-odbiorowe-suverii) ngày 9 và 10 tháng 11, trên dữ liệu bịa và trên phiên bản trước các chỉnh sửa ngày 11 tháng 11: ghi chú không được đánh dấu không có trong bất kỳ yêu cầu nào được chuẩn bị cho nhà cung cấp. Phiên bản có dòng giờ được kiểm tra bằng các bài kiểm tra khi cài đặt ngày 11 tháng 11.
- {sprawdzone} Ổ đĩa của máy tính được mã hóa. Không có mật khẩu, chỉ mô-đun bảo mật gắn sẵn trong máy tính xách tay (TPM) mở được nó, và chỉ khi thiết lập khởi động an toàn không thay đổi. Đã kiểm tra ngày 7 tháng 11: sau khi cập nhật khóa khởi động an toàn, mô-đun đã từ chối như đúng ra phải thế, và ổ đĩa chỉ mở khi nhập mật khẩu.
- {otwarte} Một phần các tệp dùng để khởi động hệ thống không được mã hóa cũng không được kiểm tra, và thiết lập phần cứng (BIOS) không có mật khẩu. Ai cầm được máy tính xách tay có thể thay đổi chúng.
- {sprawdzone} Các tài khoản tác tử tách biệt với nhau: không có quyền quản trị, và thư mục của chúng chỉ chủ sở hữu truy cập được. Đã kiểm tra ngày 7 tháng 11, trước khi lập các tài khoản của Suveria thử nghiệm: từ mỗi tài khoản, việc thử dùng quyền quản trị và ghi vào thư mục chung đều bị từ chối.
- {otwarte} Mọi tài khoản trên máy tính này đều thấy những chương trình nào đang chạy trên các tài khoản khác, và có thể kết nối với trang trò chuyện. Không có mã bí mật truy cập thì không thấy được dữ liệu, nên ở đây chỉ có mã này bảo vệ.
- {otwarte} Khóa của vùng chứa nằm trong một tệp trên cùng máy tính, bên cạnh còn có các phần của khóa khôi phục truy cập. Ai chiếm được tài khoản chạy Suveria thử nghiệm hoặc quyền quản trị sẽ đọc được mọi cuộc trò chuyện đã lưu. Mục tiêu là khóa chỉ nằm trên thiết bị của bạn ([sách trắng, mục 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} Quản trị viên máy tính, tức quỹ, kể cả người sáng lập, về mặt kỹ thuật có thể đọc các cuộc trò chuyện đã lưu. Việc chúng tôi không làm vậy, hiện bạn phải tin theo lời chúng tôi. Các tác tử làm việc trên tài khoản không có quyền quản trị. Sau cuộc trò chuyện đầu tiên, ngày 10 tháng 11, chúng tôi đặt nguyên tắc rằng các tác tử không mở vùng chứa và không đọc cuộc trò chuyện, kể cả khi sửa lỗi.
- {otwarte} Khi máy tính đang bật, ổ đĩa đã được mở. Ai lấy đi máy tính xách tay đang chạy sẽ chỉ còn bị ngăn cách với các cuộc trò chuyện bởi màn hình đăng nhập và các biện pháp bảo vệ kết nối từ xa.

## 4. OmniPortal

{jawna} OmniPortal là chương trình của chúng tôi trên cùng máy tính đó. Nó đứng giữa trang trò chuyện và nhà cung cấp mô hình: kiểm tra nhà cung cấp, mã hóa thông điệp cho nhà cung cấp và tính chi phí. Vì vậy nó thấy nội dung.

- {sprawdzone} Trước mỗi câu hỏi, OmniPortal yêu cầu máy chủ của nhà cung cấp gửi một chứng thực mới: xác nhận được bộ xử lý của máy chủ ký, cho biết chính xác chương trình nào đang chạy ở đó. OmniPortal so sánh nó với các giá trị do chính chúng tôi cố định, và khi bất kỳ bước kiểm tra nào không khớp, câu hỏi không được gửi đi. Thứ tự “chứng thực trước, câu hỏi sau” đã được chúng tôi kiểm tra trực tiếp trong [lần thử đường đi đầu tiên](acta.html#z-2026-11-02-pierwszy-test-drogi) ngày 2 tháng 11, bằng chương trình mà sau đó trở thành OmniPortal. Việc OmniPortal từ chối được kiểm tra trong thử nghiệm nghiệm thu: chứng thực đã ghi lại bị làm hỏng theo sáu cách, lần nào cũng kết thúc bằng từ chối và câu hỏi không được gửi đi.
- {otwarte} Ở mỗi câu hỏi, OmniPortal không kiểm tra bộ xử lý của máy chủ có còn đủ mọi bản vá bảo mật hay không, cũng không kiểm tra nhà sản xuất có thu hồi chứng chỉ hay không. Việc này chúng tôi thỉnh thoảng kiểm tra riêng (trạm 6).
- {sprawdzone} Trong chứng thực có ghi chính kết nối này và một mã dùng một lần mà chúng tôi đưa ra ở mỗi lần kiểm tra. Vì vậy không thể đánh tráo bằng chứng thực cũ hay của người khác. Đã kiểm tra ngày 2 tháng 11 bằng chương trình của chính chúng tôi, không dùng công cụ của nhà cung cấp.
- {sprawdzone} Nhật ký của các chương trình của chúng tôi không có nội dung trò chuyện. Đã kiểm tra trong thử nghiệm nghiệm thu ngày 10 tháng 11, trên dữ liệu bịa.
- {otwarte} Chúng tôi chưa kiểm tra các bản ghi tự động trạng thái bộ nhớ sau sự cố, nhật ký hệ thống, cũng như các báo cáo mà hệ thống gửi đi về hoạt động của nó. Chúng có thể vô tình chứa các đoạn trò chuyện.
- {otwarte} Hiện việc kiểm tra nhà cung cấp do OmniPortal của chúng tôi thực hiện, chứ không phải ứng dụng trên thiết bị của người đang trò chuyện. Người đó sẽ phải tin rằng OmniPortal làm việc này một cách đáng tin cậy. Mục tiêu là ứng dụng trên thiết bị của bạn làm việc này ([sách trắng, chương 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Giữa OmniPortal và nhà cung cấp, nội dung được mã hóa đến tận bên trong môi trường bảo vệ tính bí mật. Tuy vậy vẫn thấy được chúng tôi trò chuyện lúc nào và bao nhiêu.

- {sprawdzone} Mã hóa chỉ kết thúc bên trong môi trường bảo vệ tính bí mật của nhà cung cấp, chứ không sớm hơn trên các máy chủ của họ: kết nối được ghi trong chứng thực đã kiểm tra.
- {otwarte} Nhà cung cấp internet, nhà cung cấp mô hình và bất kỳ ai quan sát mạng đều thấy dữ liệu về cuộc trò chuyện, dù không thấy nội dung: địa chỉ mạng, thời gian, số lượng và kích thước câu hỏi. Nhà cung cấp mô hình có thể lưu các dữ liệu này. Mục tiêu là bên chuyển tiếp che địa chỉ ([sách trắng, chương 3](../whitepaper-suveria.md#s3)); hiện chưa có.
- {otwarte} Mã hóa không che độ dài câu hỏi và câu trả lời, và từ độ dài đôi khi có thể đoán ra chủ đề. Câu trả lời đến trọn một lần, không phải từng từ, nên từ bên ngoài không thấy mô hình “viết” thế nào. Cân bằng độ dài là kế hoạch, chưa phải hiện trạng.

## 6. Nhà cung cấp mô hình: môi trường bảo vệ tính bí mật

{jawna} Tại đây, bên trong phần máy chủ cô lập bằng phần cứng, nội dung được giải mã và mô hình đọc nó.

Hiện đây là một nhà cung cấp bên ngoài có máy chủ ở Hoa Kỳ và El Salvador, nơi chương trình của chúng tôi gửi câu hỏi đến, với mô hình DeepSeek-V4.1-Flash. Môi trường bảo vệ tính bí mật là phần máy chủ được cô lập, cần đóng kín ngay cả với quản trị viên máy chủ.

- {sprawdzone} Bộ xử lý máy chủ chạy ở chế độ tách bộ nhớ khỏi quản trị viên máy chủ (Intel TDX), và vào ngày kiểm tra đã có mọi bản vá bảo mật mà nhà sản xuất của nó công nhận. Đã kiểm tra ngày 2 và 9 tháng 11 bằng chương trình của chính chúng tôi, trên dữ liệu lấy từ nhà sản xuất bộ xử lý.
- {sprawdzone} Máy chủ mà OmniPortal kết nối chạy trên ảnh hệ thống từ bản phát hành đã công bố của nhà cung cấp và chỉ cho phép các chương trình trong danh sách đã công bố, trên đó mô hình được cố định. Đã kiểm tra ngày 2 tháng 11 và một lần nữa sau khi bản phát hành thay đổi, ngày 9 tháng 11; ảnh hệ thống còn được kiểm tra ngày 10 tháng 11. Nếu nhà cung cấp thay đổi ảnh hệ thống hoặc danh sách, OmniPortal sẽ từ chối gửi: nó đã hành xử như vậy trong thử nghiệm nghiệm thu, khi chúng tôi thay đổi chúng trong chứng thực đã ghi lại.
- {otwarte} Chứng thực liên quan đến máy chủ mà OmniPortal kết nối, chứ không phải từng câu hỏi. Vì vậy nó không gắn một câu hỏi cụ thể với máy và các card đồ họa tính toán câu hỏi đó.
- {na-slowo} Mô hình tính toán trên card đồ họa. Nhà cung cấp kiểm tra các card khi máy chủ khởi động bằng một chương trình thuộc bản phát hành mà chúng tôi kiểm tra, nhưng chính kết quả của bước kiểm tra này thì chúng tôi không thấy.
- {na-slowo} Nhà cung cấp tuyên bố không lưu nội dung câu hỏi và câu trả lời. Chính họ lưu ý rằng chứng thực không chứng minh chương trình sẽ không bao giờ ghi nội dung vào nhật ký.
- {otwarte} Chúng tôi không biết dữ liệu đi giữa các card đồ họa có được mã hóa hay không ([sách trắng, chương 5](../whitepaper-suveria.md#s5)).
- {otwarte} Theo mô tả của nhà cung cấp, máy chủ ghi nhớ phần đầu của các câu hỏi để trả lời nhanh hơn, dùng chung cho mọi khách hàng. Khách hàng khác không nhận được trực tiếp nội dung của người khác, nhưng có thể dựa vào tốc độ trả lời để kiểm tra phỏng đoán về cách câu hỏi của người khác bắt đầu.
- {otwarte} Chế độ bảo vệ tính bí mật không bảo vệ khỏi người có thể tiếp cận vật lý máy chủ. Năm 2025, các nhà nghiên cứu đã cho thấy với sự tiếp cận như vậy có thể dùng một thiết bị rẻ tiền để làm giả chứng thực: OmniPortal sẽ coi nó là thật, dù nội dung không được bảo vệ.
- {otwarte} Máy chủ đặt ở Hoa Kỳ và El Salvador, và dịch vụ chưa có khu vực trong Liên minh châu Âu. Con đường này không bảo vệ trước pháp luật của nơi đặt máy chủ và nơi nhà cung cấp hoạt động.

## 7. Câu trả lời và việc lưu

{szyfrowana} Câu trả lời quay về theo cùng đường. Khi được lưu, nó vào vùng chứa được mã hóa, và việc đồng bộ chỉ chuyển dữ liệu đã mã hóa.

- {sprawdzone} Không thể đọc cuộc trò chuyện đã lưu nếu không có khóa: bản sao mở được trên thiết bị được phép thứ hai, còn khi không có khóa thì việc đọc bị từ chối. Đã kiểm tra trong thử nghiệm nghiệm thu ngày 9 và 10 tháng 11.
- {otwarte} Mục bị xóa biến mất khỏi giao diện ngay, nhưng các bản sao mã hóa của nó ở bên vận hành kho lưu trữ và trong các bản sao lưu cũ có thể còn lại. Không có khóa thì chúng không đọc được, còn có khóa thì đọc được.
- {otwarte} Bản sao của vùng chứa có chứa khóa thiết bị, nên ai có bản sao thì đọc được các cuộc trò chuyện. Bản sao trên máy tính tác tử chỉ được bảo vệ bằng cơ chế khóa và quyền truy cập quản trị, còn bản sao bên ngoài máy chỉ được bảo vệ bằng mật khẩu mà người sáng lập biết. Trong các bản sao còn lại cả những mục bị xóa sau đó.
- {na-slowo} Các bản sao do những chương trình chỉ chuyển tệp và tính tổng kiểm tra tạo ra. Việc không ai mở các bản sao, phải tin theo lời.

## 8. Mọi thứ dựa trên điều gì

{podstawa} Mọi con đường đều dựa vào những thứ không thể kiểm tra đầy đủ và vào công việc chúng tôi chưa hoàn thành.

- {na-slowo} Chứng thực của máy chủ chỉ đáng giá bằng mức trung thực của nhà sản xuất bộ xử lý và độ an toàn của các khóa của họ.
- {na-slowo} Trên máy tính tác tử, chúng tôi tin theo lời phần mềm của nhà sản xuất máy tính xách tay và bộ xử lý chạy bên dưới hệ điều hành, cũng như hệ điều hành Fedora và các bản cập nhật của nó.
- {otwarte} Mã của Suveria thử nghiệm do hai mô hình trí tuệ số viết và đọc chéo cho nhau. Chưa có con người hay cuộc kiểm toán nào rà soát mã này.
- {otwarte} Kho mã của Suveria chưa công khai, nên không ai ngoài quỹ có thể kiểm tra mã nào đang chạy trên máy tính tác tử. Mục tiêu là mọi người đều có thể tự dựng chương trình và so sánh kết quả với chương trình đang chạy ([sách trắng, chương 3](../whitepaper-suveria.md#s3)).
- {otwarte} Thử nghiệm quan trọng nhất chưa diễn ra: những người có quyền bên vận hành tìm trong hệ thống các chuỗi ký tự bí mật được giấu trong các cuộc trò chuyện thử. Nếu bất kỳ ai tìm thấy chúng, kể cả chúng tôi, sự bảo vệ không có tác dụng ([sách trắng, chương 9](../whitepaper-suveria.md#s9)).

## Điều này cho thấy gì

Hiện nay nội dung cuộc trò chuyện đọc được ở bốn nơi: trên thiết bị của bạn, trên máy tính tác tử, trong OmniPortal và bên trong môi trường bảo vệ tính bí mật của nhà cung cấp. Trên đường giữa các nơi đó, nội dung được mã hóa. Đến mô hình chỉ có câu hỏi, cuộc trò chuyện và các ghi chú được đánh dấu, và chỉ đến môi trường mà chính OmniPortal đã kiểm tra chứng thực.

Hiện nay cần tin vào: quỹ, rằng quỹ không đọc các cuộc trò chuyện đã lưu; nhà cung cấp, rằng họ không lưu nội dung; nhà sản xuất bộ xử lý. Suveria thử nghiệm không bảo vệ khỏi bất kỳ ai chiếm được máy tính tác tử, quyền quản trị hoặc bản sao của vùng chứa, và không che giấu việc trò chuyện lúc nào và bao nhiêu. Chưa có bên độc lập nào kiểm tra mã. Vì thế nó chỉ dùng cho nội dung không có dữ liệu cá nhân và không có việc cần giữ kín.

Chúng tôi chỉ thay đổi tình trạng các vấn đề sau khi kiểm tra, và ghi kết quả thử nghiệm, kể cả không đạt, vào [hồ sơ của quỹ](acta.html). Nếu bạn thấy trên bản đồ này một lỗ hổng mà chúng tôi chưa liệt kê, hãy chọn đoạn đó và dùng nút “Tôi có ý kiến”, hoặc viết đến salve@novusignis.org.
